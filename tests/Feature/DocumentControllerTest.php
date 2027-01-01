<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_only_the_authenticated_users_documents_and_count(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->createDocument($user, [
            'original_name' => 'Personal notes.pdf',
            'file_name' => 'personal-notes.pdf',
            'file_size' => 2 * 1024 * 1024,
        ]);
        $this->createDocument($otherUser, [
            'original_name' => 'Private report.pdf',
            'file_name' => 'private-report.pdf',
        ]);

        $response = $this->actingAs($user)->get(route('documents.index'));

        $response->assertOk();
        $response->assertSee('Personal notes.pdf');
        $response->assertSee('2.0 MB');
        $response->assertDontSee('Private report.pdf');
        $response->assertDontSee('Product Strategy 2025.pdf');
        $response->assertSee('<span class="count-badge">1</span>', false);
    }

    public function test_shows_an_empty_state_when_the_user_has_no_documents(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('documents.index'));

        $response->assertOk();
        $response->assertSee('No documents yet');
        $response->assertSee('<span class="count-badge">0</span>', false);
    }

    public function test_chat_sidebar_lists_only_the_authenticated_users_documents(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->createDocument($user, [
            'original_name' => 'My PDF.pdf',
            'file_name' => 'my-pdf.pdf',
            'status' => 'processed',
        ]);
        $this->createDocument($otherUser, [
            'original_name' => 'Someone else.pdf',
            'file_name' => 'someone-else.pdf',
            'status' => 'processed',
        ]);

        $response = $this->actingAs($user)->get(route('chat.index'));

        $response->assertOk();
        $response->assertSee('My PDF.pdf');
        $response->assertDontSee('Someone else.pdf');
        $response->assertDontSee('Product Strategy 2025.pdf');
        $response->assertSee('<span class="list-label">RECENT <span>1</span></span>', false);
    }

    public function test_uploads_a_pdf_to_the_authenticated_users_private_folder(): void
    {
        Storage::fake('private');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('documents.store'), [
            'file' => UploadedFile::fake()->create('Quarterly Report.pdf', 32, 'application/pdf'),
        ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHas('success', 'PDF uploaded successfully.');

        $document = Document::query()->where('user_id', $user->getKey())->firstOrFail();
        $this->assertSame('Quarterly Report.pdf', $document->original_name);
        $this->assertSame('pending', $document->status);
        $this->assertSame("documents/user_{$user->getKey()}", $document->storage_directory);
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}\.pdf$/', $document->file_name);
        Storage::disk('private')->assertExists($document->storage_path);
    }

    public function test_rejects_a_file_that_is_not_a_pdf_mime_type(): void
    {
        Storage::fake('private');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('documents.index'))->post(route('documents.store'), [
            'file' => UploadedFile::fake()->create('notes.pdf', 10, 'text/plain'),
        ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHasErrors(['file']);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_rejects_a_file_without_a_pdf_extension(): void
    {
        Storage::fake('private');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('documents.index'))->post(route('documents.store'), [
            'file' => UploadedFile::fake()->create('notes.txt', 10, 'application/pdf'),
        ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHasErrors(['file']);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_deletes_the_pdf_document_and_related_chunks(): void
    {
        Storage::fake('private');
        $user = User::factory()->create();
        $document = $this->createDocument($user, [
            'original_name' => 'Handbook.pdf',
            'file_name' => 'handbook.pdf',
        ]);
        $document->chunks()->create([
            'chunk_index' => 0,
            'page_number' => 1,
            'content' => 'Sample content',
        ]);
        Storage::disk('private')->put($document->storage_path, '%PDF sample');

        $response = $this->actingAs($user)->delete(route('documents.destroy', $document));

        $response->assertRedirect(route('documents.index'));
        $this->assertDatabaseMissing('documents', ['id' => $document->getKey()]);
        $this->assertDatabaseMissing('document_chunks', ['document_id' => $document->getKey()]);
        Storage::disk('private')->assertMissing($document->storage_path);
    }

    public function test_deletes_a_document_when_its_private_file_is_already_missing(): void
    {
        Storage::fake('private');
        $user = User::factory()->create();
        $document = $this->createDocument($user, ['file_name' => 'missing.pdf']);

        $response = $this->actingAs($user)->delete(route('documents.destroy', $document));

        $response->assertRedirect(route('documents.index'));
        $this->assertDatabaseMissing('documents', ['id' => $document->getKey()]);
    }

    public function test_user_cannot_delete_another_users_document(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $document = $this->createDocument($owner, ['file_name' => 'owned.pdf']);
        Storage::disk('private')->put($document->storage_path, '%PDF sample');

        $response = $this->actingAs($otherUser)->delete(route('documents.destroy', $document));

        $response->assertNotFound();
        $this->assertDatabaseHas('documents', ['id' => $document->getKey()]);
        Storage::disk('private')->assertExists($document->storage_path);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createDocument(User $user, array $attributes = []): Document
    {
        return $user->documents()->create(array_merge([
            'original_name' => 'Sample.pdf',
            'file_name' => 'sample.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'status' => 'pending',
        ], $attributes));
    }
}

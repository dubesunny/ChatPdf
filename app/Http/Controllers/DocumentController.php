<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $documents = $request->user()->documents()->latest()->get();

        return view('documents.index', compact('documents'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var array{file: UploadedFile} $validated */
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimetypes:application/pdf', 'extensions:pdf', 'max:25600'],
        ]);

        /** @var UploadedFile $file */
        $file = $validated['file'];
        $user = $request->user();
        $fileName = Str::uuid().'.pdf';
        $targetPath = "documents/user_{$user->getKey()}/{$fileName}";
        $disk = Storage::disk('private');
        $storedPath = null;

        try {
            $storedPath = $disk->putFileAs(
                "documents/user_{$user->getKey()}",
                $file,
                $fileName,
            );

            if ($storedPath === false) {
                throw new RuntimeException('The uploaded document could not be stored.');
            }

            $user->documents()->create([
                'original_name' => $file->getClientOriginalName(),
                'file_name' => $fileName,
                'mime_type' => $file->getMimeType() ?: 'application/pdf',
                'file_size' => $file->getSize(),
                'status' => 'pending',
            ]);
        } catch (Throwable $exception) {
            try {
                if ($disk->exists($targetPath)) {
                    $disk->delete($targetPath);
                }
            } catch (Throwable $cleanupException) {
                report($cleanupException);
            }

            Log::error('Document upload failed.', [
                'user_id' => $user->getKey(),
                'exception' => $exception,
            ]);

            return back()->withErrors([
                'file' => 'The PDF could not be saved. Please try again.',
            ]);
        }

        return redirect()->route('documents.index')->with('success', 'PDF uploaded successfully.');
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        $ownedDocument = $request->user()->documents()->whereKey($document->getKey())->firstOrFail();
        $disk = Storage::disk('private');

        try {
            DB::transaction(function () use ($disk, $ownedDocument): void {
                if (! $ownedDocument->delete()) {
                    throw new RuntimeException('The document record could not be deleted.');
                }

                if ($ownedDocument->file_name !== null
                    && $disk->exists($ownedDocument->storage_path)
                    && ! $disk->delete($ownedDocument->storage_path)) {
                    throw new RuntimeException('The uploaded PDF could not be deleted from storage.');
                }
            });
        } catch (Throwable $exception) {
            Log::error('Document deletion failed.', [
                'document_id' => $ownedDocument->getKey(),
                'user_id' => $request->user()->getKey(),
                'exception' => $exception,
            ]);

            return back()->with('document_error', 'The PDF could not be deleted. Please try again.');
        }

        return redirect()->route('documents.index')->with('success', 'Document deleted.');
    }
}

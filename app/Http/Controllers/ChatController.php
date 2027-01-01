<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $documents = $request->user()->documents()->latest()->get();
        $selectedDocument = $documents->firstWhere('status', 'processed');

        return view('chat.index', compact('documents', 'selectedDocument'));
    }
}

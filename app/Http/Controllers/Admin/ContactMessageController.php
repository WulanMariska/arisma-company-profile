<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ContactMessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function __construct(
        private ContactMessageService $contactMessageService
    ) {}

    public function index(): View
    {
        return view('admin.contact-messages.index', [
            'messages' => $this->contactMessageService->paginate(),
            'unreadCount' => $this->contactMessageService->countUnread(),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        $this->contactMessageService->markAsRead($contactMessage);

        return view('admin.contact-messages.show', [
            'contactMessage' => $contactMessage,
        ]);
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $this->contactMessageService->delete($contactMessage);

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}

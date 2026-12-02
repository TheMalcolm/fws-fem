<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactStoreRequest;
use App\Models\ContactCase;
use App\Models\User;
use App\Notifications\ContactAdminNotification;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function store(ContactStoreRequest $request)
    {
        $validatedData = $request->validated();
        
        DB::transaction(function () use ($validatedData) {
            $notifiableUsers = User::all();
            $contactCase = ContactCase::create($validatedData);

            foreach ($notifiableUsers as $user) {
                $user->notify(new ContactAdminNotification(
                    $validatedData['name'],
                    $validatedData['email'],
                    $validatedData['message']
                ));
            }
        });

        return response()->json([
            'success' => true,
        ]);
    }
}

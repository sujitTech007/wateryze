<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminNewsletterSubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $query = NewsletterSubscriber::query()->latest('subscribed_at');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();
            $query->where('email', 'like', '%'.$search.'%');
        }

        return view('admin.newsletter-subscribers.index', [
            'subscribers' => $query->paginate(25)->withQueryString(),
        ]);
    }
}

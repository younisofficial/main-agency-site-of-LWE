<?php

namespace App\Http\Controllers;

use App\Mail\MeetingCancelled;
use App\Models\ContactMessage;
use App\Models\Meeting;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.messages');
        }

        return view('admin.login', ['hasAdmin' => User::exists()]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email or password is wrong.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.messages'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function messages(Request $request)
    {
        $show = $request->query('show') === 'all' ? 'all' : 'new';

        $messages = ContactMessage::query()
            ->when($show === 'new', fn ($q) => $q->whereNull('read_at'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages', [
            'messages' => $messages,
            'show' => $show,
            'newCount' => ContactMessage::whereNull('read_at')->count(),
            'allCount' => ContactMessage::count(),
            'serviceNames' => Service::pluck('title', 'slug')->merge(collect(config('content.services'))->pluck('name', 'slug')),
        ]);
    }

    /** Calls booked through /book-a-call */
    public function meetings(Request $request)
    {
        $show = $request->query('show') === 'past' ? 'past' : 'upcoming';

        $meetings = Meeting::query()
            ->when($show === 'upcoming',
                fn ($q) => $q->where('starts_at', '>=', now()->subHour())->where('status', 'booked')->orderBy('starts_at'),
                fn ($q) => $q->where(fn ($q) => $q->where('starts_at', '<', now()->subHour())->orWhere('status', '!=', 'booked'))->orderByDesc('starts_at'))
            ->paginate(30)
            ->withQueryString();

        return view('admin.meetings', [
            'meetings' => $meetings,
            'show' => $show,
            'upcomingCount' => Meeting::where('starts_at', '>=', now()->subHour())->where('status', 'booked')->count(),
        ]);
    }

    public function meetingStatus(Request $request, Meeting $meeting)
    {
        $status = $request->validate(['status' => ['required', 'in:done,cancelled,booked']])['status'];
        $meeting->update(['status' => $status]);

        if ($status === 'cancelled' && $request->boolean('notify')) {
            try {
                Mail::to($meeting->email, $meeting->name)->send(new MeetingCancelled($meeting));
            } catch (\Throwable $e) {
                Log::warning('Cancel email failed: '.$e->getMessage());
            }
        }

        return back()->with('status', 'Meeting updated.');
    }

    public function toggleDone(ContactMessage $message)
    {
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return back();
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return back();
    }

    public function passwordForm()
    {
        return view('admin.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Your current password is wrong.',
        ]);

        $user = $request->user();
        $user->forceFill(['password' => Hash::make($request->input('password'))])->save();

        // Stay logged in on this device after the password changes.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.password')->with('status', 'Password changed.');
    }
}

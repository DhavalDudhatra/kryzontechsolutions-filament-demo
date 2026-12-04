<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CustomerAddressController extends Controller
{
    public function index(Request $request): Response
    {
        $addresses = $request->user()->addresses()->latest()->get()->map(fn (Address $address): array => [
            'id' => $address->id,
            'label' => $address->label,
            'full_name' => $address->full_name,
            'phone' => $address->phone,
            'address_line1' => $address->address_line1,
            'address_line2' => $address->address_line2,
            'city' => $address->city,
            'state' => $address->state,
            'postal_code' => $address->postal_code,
            'country' => $address->country,
            'is_default' => $address->is_default,
        ])->values();

        return Inertia::render('account/addresses', [
            'addresses' => $addresses,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
                'label' => ['nullable', 'string', 'max:50'],
                'full_name' => ['required', 'string', 'max:255'],
                'phone' => ['nullable', 'string', 'max:30'],
                'address_line1' => ['required', 'string', 'max:255'],
                'address_line2' => ['nullable', 'string', 'max:255'],
                'city' => ['required', 'string', 'max:120'],
                'state' => ['nullable', 'string', 'max:120'],
                'postal_code' => ['required', 'string', 'max:20'],
                'country' => ['required', 'string', 'max:120'],
                'is_default' => ['boolean'],
            ]);

            $address = $request->user()->addresses()->create($data);

            if ($address->is_default) {
                $request->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            return redirect()->route('account.addresses');
        } catch (\ValidationException $e) {
            return redirect()->back()->withErrors($e->message());
        }
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 404);

        try {
            $data = $request->validate([
                'label' => ['nullable', 'string', 'max:50'],
                'full_name' => ['required', 'string', 'max:255'],
                'phone' => ['nullable', 'string', 'max:30'],
                'address_line1' => ['required', 'string', 'max:255'],
                'address_line2' => ['nullable', 'string', 'max:255'],
                'city' => ['required', 'string', 'max:120'],
                'state' => ['nullable', 'string', 'max:120'],
                'postal_code' => ['required', 'string', 'max:20'],
                'country' => ['required', 'string', 'max:120'],
                'is_default' => ['boolean'],
            ]);

            $address->update($data);

            if ($address->is_default) {
                $request->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            return redirect()->route('account.addresses');
        } catch (\ValidationException $e) {
            return redirect()->back()->withErrors($e->message());
        }
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 404);

        $address->delete();

        return redirect()->route('account.addresses');
    }
}
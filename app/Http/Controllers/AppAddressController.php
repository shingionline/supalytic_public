<?php

namespace App\Http\Controllers;

use App\Helpers\Helpers;
use Exception;
use App\Models\User;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppAddressController extends Controller
{
    public function list()
    {
        $user = Auth::user();
        return Address::where('user_id', $user->id)->orderBy('id','desc')->get();
    }

    public function selected()
    {
        $user = Auth::user();
        return Address::where('user_id', $user->id)->where('selected', 1)->first();
    }

    public function choose(Request $request)
    {
        $user = Auth::user();
        $address_id = $request->input('address_id');
        Address::where('user_id', $user->id)->update(['selected' => 0]);
        Address::where('user_id', $user->id)->where('id', $address_id)->update(['selected' => 1]);
    }

    public function update(Request $request)
    {
        $data = $request->all();
        $address = $data['address'];
        $address_id = $address['id'];

        Address::where('id', $address_id)->update([
            'receiver_name' => $address['receiver_name'],
            'receiver_phone' => $address['receiver_phone'],
            'street_address' => $address['street_address'],
            'building' => $address['building'],
            'unit_number' => Helpers::formatUnit($address['unit_number']),
            'suburb' => $address['suburb'],
            'postal_code' => $address['postal_code'],
            'city' => $address['city'],
            'province' => $address['province'],
            'country' => $address['country']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Updated successfully',
        ]);

    }

    public function update_shipping(Request $request)
    {
        $user_id = Auth::id();
        $data = $request->all();
        $address = (object) $data['address'];

        User::where('id', $user_id)->update([
            'business_name' => $address->business_name,
            'business_address' => $address->business_address,
            'business_building' => $address->business_building,
            'business_unit_number' => Helpers::formatUnit($address->business_unit_number),
            'business_suburb' => $address->business_suburb,
            'business_city' => $address->business_city,
            'business_postal_code' => $address->business_postal_code,
            'business_province' => $address->business_province,
            'business_country' => $address->business_country,
            'business_phone' => $this->formatPhone($address->business_phone)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Address updated',
        ]);

    }

    public function formatPhone($phone)
    {
        // if first character is 0, replace it with +27
        if (substr($phone, 0, 1) == '0') {
            $phone = '+27' . substr($phone, 1);
        }

        // if first character is 27, replace it with +27
        if (substr($phone, 0, 2) == '27') {
            $phone = '+' . $phone;
        }

        return $phone;
    }

    public function delete(Request $request)
    {
        try {

            $address_id = $request->input('address_id');

            Address::where('id', $address_id)->delete();

            return response()->json([
                'success' => true
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

    }

    public function add(Request $request)
    {
        try {

            $user = Auth::user();

            $newAddress = $request->input('address');

            $addresses = Address::where('user_id', $user->id)->get();

            $selected = (count($addresses) == 0) ? 1 : 0;

            $unit_number = $newAddress['unit_number'] ?? null;

            $address = new Address();
            $address->user_id = $user->id;
            $address->receiver_name = $newAddress['receiver_name'];
            $address->receiver_phone = $newAddress['receiver_phone'];
            $address->street_address = $newAddress['street_address'];
            $address->building = $newAddress['building'] ?? null;
            $address->business_name = $newAddress['business_name'] ?? null;
            $address->unit_number = $unit_number ? Helpers::formatUnit($unit_number) : null;
            $address->suburb = $newAddress['suburb'];
            $address->postal_code = $newAddress['postal_code'];
            $address->city = $newAddress['city'];
            $address->province = $newAddress['province'];
            $address->country = $newAddress['country'];
            $address->selected = $selected;
            $address->save();

            return response()->json([
                'success' => true,
                'message' => 'Address added successfully'
            ], 200);
        
        } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
        }

}

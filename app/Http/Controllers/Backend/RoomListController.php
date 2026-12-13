<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRoomList;
use App\Models\Room;
use App\Models\RoomNumber;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RoomListController extends Controller
{
    public function ViewRoomList(){

         $room_number_list = RoomNumber::with(['room_type','last_booking.booking:id,check_in,check_out,status,code,name,phone'])->orderBy('room_type_id','asc')
         ->leftJoin('room_types','room_types.id','room_numbers.room_type_id')
         ->leftJoin('booking_room_lists','booking_room_lists.room_number_id','room_numbers.id')
         ->leftJoin('bookings','bookings.id','booking_room_lists.booking_id')
         ->select(
            'room_numbers.*',
            'room_numbers.id as id',
            'room_types.name',
            'bookings.id as booking_id',
            'bookings.check_in',
            'bookings.check_out',
            'bookings.name as customer_name',
            'bookings.phone as customer_phone',
            'bookings.status as booking_stauts',
            'bookings.code as booking_no'
         )
         ->orderBy('room_types.id','asc')
         ->orderBy('bookings.id','desc')
         ->get();

         return view('backend.allroom.roomlist.view_roomlist',compact('room_number_list'));

    } // End Method 


    public function AddRoomList(){

        $roomtype = RoomType::all();
        return view('backend.allroom.roomlist.add_roomlist',compact('roomtype'));

    }// End Method


    public function StoreRoomList(Request $request)
    {
        if ($request->check_in == $request->check_out) {
            return redirect()->back()->withInput()->with([
                'message' => 'Check-in and check-out cannot be the same day.',
                'alert-type' => 'error',
            ]);
        }

        $room = Room::findOrFail($request->room_id);
        $checkIn = date('Y-m-d', strtotime($request->check_in));
        $checkOut = date('Y-m-d', strtotime($request->check_out));
        $roomsWanted = (int) $request->number_of_rooms;

        $perRoom = max(1, (int) ($room->room_capacity ?: $room->total_adult));
        if ((int) $request->number_of_person > $perRoom * max(1, $roomsWanted)) {
            return redirect()->back()->withInput()->with([
                'message' => "One room sleeps up to {$perRoom} guest(s). Add another room.",
                'alert-type' => 'error',
            ]);
        }

        $total_nights = Booking::stayNights($checkIn, $checkOut);
        $subtotal = $room->price * $total_nights * $roomsWanted;
        $discount = ($room->discount / 100) * $subtotal;
        $total_price = $subtotal - $discount;

        try {
            DB::transaction(function () use ($request, $room, $checkIn, $checkOut, $roomsWanted, $total_nights, $subtotal, $discount, $total_price) {
                Room::whereKey($room->id)->lockForUpdate()->firstOrFail();

                if (Booking::availableRooms($room->id, $checkIn, $checkOut) < $roomsWanted) {
                    throw new \RuntimeException('sold_out');
                }

                $data = new Booking();
                $data->rooms_id = $room->id;
                $data->user_id = Auth::id();
                $data->check_in = $checkIn;
                $data->check_out = $checkOut;
                $data->persion = $request->number_of_person;
                $data->number_of_rooms = $roomsWanted;
                $data->total_night = $total_nights;
                $data->actual_price = $room->price;
                $data->subtotal = $subtotal;
                $data->discount = $discount;
                $data->total_price = $total_price;
                $data->payment_method = 'COD';
                $data->payment_status = 0;
                $data->name = $request->name;
                $data->email = $request->email;
                $data->phone = $request->phone;
                $data->country = $request->country;
                $data->state = $request->state;
                $data->zip_code = $request->zip_code;
                $data->address = $request->address;
                $data->code = Booking::generateCode();
                $data->status = Booking::STATUS_PENDING;
                $data->created_at = Carbon::now();
                $data->save();

                $data->syncBookedDates();
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() !== 'sold_out') {
                throw $e;
            }

            return redirect()->back()->withInput()->with([
                'message' => 'Those rooms are no longer free for the dates you chose.',
                'alert-type' => 'error',
            ]);
        }

        return redirect()->back()->with([
            'message' => 'Booking added successfully.',
            'alert-type' => 'success',
        ]);
    } 




}
 
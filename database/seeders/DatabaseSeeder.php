<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Role;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\FoodMenu;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\FoodOrder;
use App\Models\FoodOrderItem;
use App\Models\LaundryRequest;
use App\Models\HousekeepingInspection;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Roles
        $roles = [
            ['id' => Role::ADMIN, 'name' => 'Administrator'],
            ['id' => Role::FRONT_OFFICE, 'name' => 'Front Office'],
            ['id' => Role::HOUSEKEEPING, 'name' => 'Housekeeping'],
            ['id' => Role::FOOD_BEVERAGE, 'name' => 'Food & Beverage'],
        ];
        foreach ($roles as $role) {
            Role::create($role);
        }

        // 2. Seed Users
        User::create([
            'role_id' => Role::ADMIN,
            'name' => 'Admin OvvO',
            'email' => 'admin@ovvo.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => Role::FRONT_OFFICE,
            'name' => 'FO Staff',
            'email' => 'fo@ovvo.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => Role::HOUSEKEEPING,
            'name' => 'HK Staff',
            'email' => 'hk@ovvo.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => Role::FOOD_BEVERAGE,
            'name' => 'FB Staff',
            'email' => 'fb@ovvo.com',
            'password' => Hash::make('password'),
        ]);

        // 3. Seed Room Types
        $roomTypes = [
            [
                'id' => 1,
                'name' => 'Standard Room',
                'capacity' => 2,
                'base_price' => 350000,
                'breakfast_included' => false,
            ],
            [
                'id' => 2,
                'name' => 'Superior Room',
                'capacity' => 3,
                'base_price' => 500000,
                'breakfast_included' => false,
            ],
            [
                'id' => 3,
                'name' => 'Deluxe Room',
                'capacity' => 3,
                'base_price' => 650000,
                'breakfast_included' => true,
            ],
            [
                'id' => 4,
                'name' => 'Studio Room',
                'capacity' => 4,
                'base_price' => 750000,
                'breakfast_included' => true,
            ],
            [
                'id' => 5,
                'name' => 'Suite Room',
                'capacity' => 4,
                'base_price' => 1200000,
                'breakfast_included' => true,
            ],
            [
                'id' => 6,
                'name' => 'Connecting Room',
                'capacity' => 6,
                'base_price' => 1500000,
                'breakfast_included' => true,
            ],
        ];
        foreach ($roomTypes as $type) {
            RoomType::create($type);
        }

        // 4. Seed Rooms
        $rooms = [
            // Floor 1 (Standard & Superior)
            ['room_number' => '101', 'room_type_id' => 1, 'status' => 'occupied', 'floor' => 1],
            ['room_number' => '102', 'room_type_id' => 1, 'status' => 'dirty', 'floor' => 1],
            ['room_number' => '103', 'room_type_id' => 1, 'status' => 'available', 'floor' => 1],
            ['room_number' => '104', 'room_type_id' => 1, 'status' => 'available', 'floor' => 1],
            ['room_number' => '105', 'room_type_id' => 1, 'status' => 'maintenance', 'floor' => 1],
            ['room_number' => '106', 'room_type_id' => 2, 'status' => 'reserved', 'floor' => 1],
            ['room_number' => '107', 'room_type_id' => 2, 'status' => 'available', 'floor' => 1],
            ['room_number' => '108', 'room_type_id' => 2, 'status' => 'available', 'floor' => 1],
            
            // Floor 2 (Deluxe & Studio)
            ['room_number' => '201', 'room_type_id' => 3, 'status' => 'occupied', 'floor' => 2],
            ['room_number' => '202', 'room_type_id' => 3, 'status' => 'available', 'floor' => 2],
            ['room_number' => '203', 'room_type_id' => 3, 'status' => 'available', 'floor' => 2],
            ['room_number' => '204', 'room_type_id' => 3, 'status' => 'dirty', 'floor' => 2],
            ['room_number' => '205', 'room_type_id' => 4, 'status' => 'occupied', 'floor' => 2],
            ['room_number' => '206', 'room_type_id' => 4, 'status' => 'available', 'floor' => 2],
            
            // Floor 3 (Suite & Connecting)
            ['room_number' => '301', 'room_type_id' => 5, 'status' => 'available', 'floor' => 3],
            ['room_number' => '302', 'room_type_id' => 5, 'status' => 'occupied', 'floor' => 3],
            ['room_number' => '303', 'room_type_id' => 5, 'status' => 'available', 'floor' => 3],
            ['room_number' => '304', 'room_type_id' => 6, 'status' => 'available', 'floor' => 3],
            ['room_number' => '305', 'room_type_id' => 6, 'status' => 'reserved', 'floor' => 3],
        ];
        foreach ($rooms as $room) {
            Room::create($room);
        }

        // 5. Seed Food Menus
        $menus = [
            ['name' => 'Nasi Goreng Special', 'price' => 25000, 'category' => 'food'],
            ['name' => 'Mie Goreng Seafood', 'price' => 22000, 'category' => 'food'],
            ['name' => 'Club Sandwich', 'price' => 35000, 'category' => 'food'],
            ['name' => 'Ayam Bakar Madu', 'price' => 30000, 'category' => 'food'],
            ['name' => 'Es Teh Manis', 'price' => 5000, 'category' => 'beverage'],
            ['name' => 'Jus Alpukat', 'price' => 15000, 'category' => 'beverage'],
            ['name' => 'Kopi Latte', 'price' => 18000, 'category' => 'beverage'],
            ['name' => 'Air Mineral', 'price' => 5000, 'category' => 'beverage'],
        ];
        foreach ($menus as $menu) {
            FoodMenu::create($menu);
        }

        // 6. Seed Guests
        $guest1 = Guest::create(['name' => 'Budi Santoso', 'phone' => '08123456789', 'email' => 'budi@gmail.com', 'identity_number' => '3171012345670001']);
        $guest2 = Guest::create(['name' => 'Siti Aminah', 'phone' => '08198765432', 'email' => 'siti@gmail.com', 'identity_number' => '3171012345670002']);
        $guest3 = Guest::create(['name' => 'John Doe', 'phone' => '08987654321', 'email' => 'john.doe@gmail.com', 'identity_number' => '3171012345670003']);
        $guest4 = Guest::create(['name' => 'Jane Smith', 'phone' => '08112233445', 'email' => 'jane@gmail.com', 'identity_number' => '3171012345670004']);

        // 7. Seed Bookings & Transactions

        // Active Booking 1: Budi Santoso in Room 101 (Standard)
        $booking1 = Booking::create([
            'booking_code' => 'OVVO-101-20260623',
            'guest_id' => $guest1->id,
            'room_id' => Room::where('room_number', '101')->first()->id,
            'check_in_date' => Carbon::now()->subDays(2),
            'check_out_date' => Carbon::now()->addDays(2),
            'status' => 'checked_in',
            'extra_beds' => 1,
            'extra_bed_charge' => 150000,
            'total_price' => 1550000, // 4 nights x 350k + 150k extra bed
        ]);
        Payment::create([
            'booking_id' => $booking1->id,
            'method' => 'card',
            'amount' => 1550000,
            'status' => 'paid',
            'paid_at' => Carbon::now()->subDays(2),
        ]);

        // Active Booking 2: Siti Aminah in Room 201 (Deluxe)
        $booking2 = Booking::create([
            'booking_code' => 'OVVO-201-20260623',
            'guest_id' => $guest2->id,
            'room_id' => Room::where('room_number', '201')->first()->id,
            'check_in_date' => Carbon::now()->subDays(1),
            'check_out_date' => Carbon::now()->addDays(3),
            'status' => 'checked_in',
            'extra_beds' => 0,
            'extra_bed_charge' => 0,
            'total_price' => 2600000, // 4 nights x 650k
        ]);
        Payment::create([
            'booking_id' => $booking2->id,
            'method' => 'qris',
            'amount' => 2600000,
            'status' => 'paid',
            'paid_at' => Carbon::now()->subDays(1),
        ]);

        // Active Booking 3: John Doe in Room 205 (Studio)
        $booking3 = Booking::create([
            'booking_code' => 'OVVO-205-20260623',
            'guest_id' => $guest3->id,
            'room_id' => Room::where('room_number', '205')->first()->id,
            'check_in_date' => Carbon::now()->subDays(3),
            'check_out_date' => Carbon::now()->subDays(1), // Should have checked out, but dirty
            'status' => 'checked_in',
            'extra_beds' => 0,
            'extra_bed_charge' => 0,
            'total_price' => 1500000, // 2 nights x 750k
        ]);
        Payment::create([
            'booking_id' => $booking3->id,
            'method' => 'transfer',
            'amount' => 1500000,
            'status' => 'paid',
            'paid_at' => Carbon::now()->subDays(3),
        ]);

        // Reserved Booking 4: Jane Smith in Room 106 (Superior)
        $booking4 = Booking::create([
            'booking_code' => 'OVVO-106-20260625',
            'guest_id' => $guest4->id,
            'room_id' => Room::where('room_number', '106')->first()->id,
            'check_in_date' => Carbon::now()->addDays(2),
            'check_out_date' => Carbon::now()->addDays(5),
            'status' => 'reserved',
            'extra_beds' => 0,
            'extra_bed_charge' => 0,
            'total_price' => 1500000, // 3 nights x 500k
        ]);
        Payment::create([
            'booking_id' => $booking4->id,
            'method' => 'cash',
            'amount' => 1500000,
            'status' => 'pending',
        ]);

        // Past Completed Bookings (to generate revenue reports)
        // Guest Budi in 103 (Standard)
        $bookingPast1 = Booking::create([
            'booking_code' => 'OVVO-103-PAST1',
            'guest_id' => $guest1->id,
            'room_id' => Room::where('room_number', '103')->first()->id,
            'check_in_date' => Carbon::now()->subDays(10),
            'check_out_date' => Carbon::now()->subDays(7),
            'status' => 'checked_out',
            'total_price' => 1050000, // 3 nights x 350k
        ]);
        Payment::create([
            'booking_id' => $bookingPast1->id,
            'method' => 'cash',
            'amount' => 1050000,
            'status' => 'paid',
            'paid_at' => Carbon::now()->subDays(10),
        ]);
        HousekeepingInspection::create([
            'room_id' => $bookingPast1->room_id,
            'booking_id' => $bookingPast1->id,
            'condition_notes' => 'Room clean, no issues.',
            'damage_charge' => 0,
            'status' => 'completed',
        ]);

        // Guest Jane in 302 (Suite)
        $bookingPast2 = Booking::create([
            'booking_code' => 'OVVO-302-PAST2',
            'guest_id' => $guest4->id,
            'room_id' => Room::where('room_number', '302')->first()->id,
            'check_in_date' => Carbon::now()->subDays(8),
            'check_out_date' => Carbon::now()->subDays(5),
            'status' => 'checked_out',
            'total_price' => 3600000, // 3 nights x 1.2jt
        ]);
        Payment::create([
            'booking_id' => $bookingPast2->id,
            'method' => 'transfer',
            'amount' => 3600000,
            'status' => 'paid',
            'paid_at' => Carbon::now()->subDays(8),
        ]);
        HousekeepingInspection::create([
            'room_id' => $bookingPast2->room_id,
            'booking_id' => $bookingPast2->id,
            'condition_notes' => 'Broken glass bowl.',
            'damage_charge' => 150000,
            'status' => 'completed',
        ]);

        // 8. Seed F&B orders
        $order1 = FoodOrder::create([
            'booking_id' => $booking1->id,
            'room_id' => $booking1->room_id,
            'status' => 'delivered',
            'total_price' => 55000,
        ]);
        FoodOrderItem::create(['food_order_id' => $order1->id, 'menu_id' => 1, 'qty' => 2, 'price' => 25000]); // 2x Nasi Goreng
        FoodOrderItem::create(['food_order_id' => $order1->id, 'menu_id' => 5, 'qty' => 1, 'price' => 5000]);  // Es Teh

        $order2 = FoodOrder::create([
            'booking_id' => $booking2->id,
            'room_id' => $booking2->room_id,
            'status' => 'preparing',
            'total_price' => 45000,
        ]);
        FoodOrderItem::create(['food_order_id' => $order2->id, 'menu_id' => 4, 'qty' => 1, 'price' => 30000]); // Ayam Bakar
        FoodOrderItem::create(['food_order_id' => $order2->id, 'menu_id' => 6, 'qty' => 1, 'price' => 15000]); // Jus Alpukat

        // 9. Seed Laundry
        LaundryRequest::create([
            'booking_id' => $booking1->id,
            'room_id' => $booking1->room_id,
            'status' => 'completed',
            'charge' => 40000,
            'notes' => '2 shirts, 2 pants. Urgent.',
        ]);
        LaundryRequest::create([
            'booking_id' => $booking2->id,
            'room_id' => $booking2->room_id,
            'status' => 'processing',
            'charge' => 20000,
            'notes' => '1 dress. Regular.',
        ]);

        // 10. Seed Active Housekeeping inspection
        // When John Doe checkout in Room 205 (which is currently occupied or checkout request)
        HousekeepingInspection::create([
            'room_id' => Room::where('room_number', '102')->first()->id, // Room 102 is dirty
            'booking_id' => $bookingPast1->id,
            'condition_notes' => 'Need standard cleaning, check towels.',
            'damage_charge' => 0,
            'status' => 'pending',
        ]);
    }
}

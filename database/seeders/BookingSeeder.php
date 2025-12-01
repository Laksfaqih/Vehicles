<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingApproval;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Sample booking 1 - Approved
        $booking1 = Booking::create([
            'booking_number' => 'BK-' . date('Ymd') . '-0001',
            'admin_id' => 1, // Admin Utama
            'vehicle_id' => 1, // Toyota Innova
            'driver_id' => 1, // Budi Santoso
            'purpose' => 'Kunjungan ke site tambang A untuk inspeksi rutin bulanan',
            'start_datetime' => Carbon::now()->addDays(1)->setTime(8, 0),
            'end_datetime' => Carbon::now()->addDays(1)->setTime(17, 0),
            'destination' => 'Site Tambang A - Kalimantan Timur',
            'status' => 'approved',
            'current_approval_level' => 2,
            'required_approval_levels' => 2,
            'approved_at' => Carbon::now(),
        ]);

        // Approvals for booking 1
        BookingApproval::create([
            'booking_id' => $booking1->id,
            'approver_id' => 3, // Approver Level 1
            'approval_level' => 1,
            'status' => 'approved',
            'notes' => 'Disetujui untuk inspeksi rutin',
            'approved_at' => Carbon::now()->subHours(2),
        ]);

        BookingApproval::create([
            'booking_id' => $booking1->id,
            'approver_id' => 4, // Approver Level 2
            'approval_level' => 2,
            'status' => 'approved',
            'notes' => 'Approved by Manager',
            'approved_at' => Carbon::now()->subHours(1),
        ]);

        // Sample booking 2 - Pending Level 1
        $booking2 = Booking::create([
            'booking_number' => 'BK-' . date('Ymd') . '-0002',
            'admin_id' => 1,
            'vehicle_id' => 3, // Toyota Fortuner
            'driver_id' => 2, // Ahmad Yani
            'purpose' => 'Antar tamu VIP dari kantor pusat ke site',
            'start_datetime' => Carbon::now()->addDays(2)->setTime(9, 0),
            'end_datetime' => Carbon::now()->addDays(2)->setTime(16, 0),
            'destination' => 'Site Tambang B - Kalimantan Selatan',
            'status' => 'pending',
            'current_approval_level' => 0,
            'required_approval_levels' => 2,
        ]);

        // Approval Level 1 - Pending
        BookingApproval::create([
            'booking_id' => $booking2->id,
            'approver_id' => 3, // Approver Level 1
            'approval_level' => 1,
            'status' => 'pending',
        ]);

        // Approval Level 2 - Pending (will be processed after level 1)
        BookingApproval::create([
            'booking_id' => $booking2->id,
            'approver_id' => 4, // Approver Level 2
            'approval_level' => 2,
            'status' => 'pending',
        ]);

        // Sample booking 3 - Pending Level 2 (Level 1 already approved)
        $booking3 = Booking::create([
            'booking_number' => 'BK-' . date('Ymd') . '-0003',
            'admin_id' => 2, // Admin Cabang
            'vehicle_id' => 7, // Isuzu Elf (cargo)
            'driver_id' => 4, // Dedi Kurniawan
            'purpose' => 'Pengiriman equipment mining ke site C',
            'start_datetime' => Carbon::now()->addDays(3)->setTime(7, 0),
            'end_datetime' => Carbon::now()->addDays(3)->setTime(18, 0),
            'destination' => 'Site Tambang C - Sulawesi',
            'status' => 'pending',
            'current_approval_level' => 1,
            'required_approval_levels' => 2,
        ]);

        // Approval Level 1 - Approved
        BookingApproval::create([
            'booking_id' => $booking3->id,
            'approver_id' => 5, // Approver Level 1 - Koordinator
            'approval_level' => 1,
            'status' => 'approved',
            'notes' => 'Equipment sudah ready, disetujui',
            'approved_at' => Carbon::now()->subMinutes(30),
        ]);

        // Approval Level 2 - Pending
        BookingApproval::create([
            'booking_id' => $booking3->id,
            'approver_id' => 4, // Approver Level 2
            'approval_level' => 2,
            'status' => 'pending',
        ]);

        // Sample booking 4 - Rejected
        $booking4 = Booking::create([
            'booking_number' => 'BK-' . date('Ymd') . '-0004',
            'admin_id' => 1,
            'vehicle_id' => 5, // Honda Mobilio Rental
            'driver_id' => 5, // Eko Wijaya
            'purpose' => 'Keperluan pribadi karyawan',
            'start_datetime' => Carbon::now()->addDays(4)->setTime(10, 0),
            'end_datetime' => Carbon::now()->addDays(4)->setTime(15, 0),
            'destination' => 'Jakarta - Bandung',
            'status' => 'rejected',
            'current_approval_level' => 0,
            'required_approval_levels' => 2,
        ]);

        // Approval Level 1 - Rejected
        BookingApproval::create([
            'booking_id' => $booking4->id,
            'approver_id' => 3,
            'approval_level' => 1,
            'status' => 'rejected',
            'notes' => 'Kendaraan perusahaan tidak boleh untuk keperluan pribadi',
            'approved_at' => Carbon::now()->subHours(3),
        ]);

        BookingApproval::create([
            'booking_id' => $booking4->id,
            'approver_id' => 4,
            'approval_level' => 2,
            'status' => 'pending', // won't be processed karena sudah rejected
        ]);
    }
}

<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Booking::with(['vehicle', 'driver', 'admin', 'approvals.approver']);

        // Apply filters
        if ($this->startDate) {
            $query->whereDate('start_datetime', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('end_datetime', '<=', $this->endDate);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Booking Number',
            'Vehicle',
            'Type',
            'Ownership',
            'Driver',
            'Purpose',
            'Destination',
            'Start DateTime',
            'End DateTime',
            'Status',
            'Approval Level',
            'Level 1 Approver',
            'Level 1 Status',
            'Level 2 Approver',
            'Level 2 Status',
            'Created By',
            'Created At',
        ];
    }

    /**
     * @param mixed $booking
     * @return array
     */
    public function map($booking): array
    {
        $level1Approval = $booking->approvals->where('approval_level', 1)->first();
        $level2Approval = $booking->approvals->where('approval_level', 2)->first();

        return [
            $booking->booking_number,
            $booking->vehicle->license_plate,
            ucfirst($booking->vehicle->type),
            ucfirst($booking->vehicle->ownership),
            $booking->driver->name,
            $booking->purpose,
            $booking->destination,
            $booking->start_datetime->format('Y-m-d H:i:s'),
            $booking->end_datetime->format('Y-m-d H:i:s'),
            ucfirst($booking->status),
            $booking->current_approval_level,
            $level1Approval ? $level1Approval->approver->name : '-',
            $level1Approval ? ucfirst($level1Approval->status) : '-',
            $level2Approval ? $level2Approval->approver->name : '-',
            $level2Approval ? ucfirst($level2Approval->status) : '-',
            $booking->admin->name,
            $booking->created_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as header
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '3B82F6']
                ],
                'color' => ['rgb' => 'FFFFFF']
            ],
        ];
    }
}

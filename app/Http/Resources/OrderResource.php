<?php

namespace App\Http\Resources;

use App\Enum\OrderStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'service_name' => $this->serviceable?->name ?? '—',
            'order_number' => $this->order_number,
            'order_date' => $this->created_at?->format('d / m / Y'),
            'status_text' => $this->getStatusText(),
            'status' => $this->status,
        ];
    }

    private function getStatusText(): string
    {
        return match ($this->status) {
            'pending' => app()->getLocale() === 'ar' ? 'تم الاستلام' : 'Received',
            'in_progress' => app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Under Review',
            'completed' => app()->getLocale() === 'ar' ? 'اكتمل' : 'Completed',
            'cancelled' => app()->getLocale() === 'ar' ? 'تم الإلغاء' : 'Cancelled',
            default => app()->getLocale() === 'ar' ? 'غير معروف' : 'Unknown',
        };
    }


}

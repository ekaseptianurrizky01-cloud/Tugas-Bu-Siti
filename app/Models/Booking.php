<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 
        'service_id', 
        'booking_date', 
        'start_time', 
        'end_time',
        'quantity', 
        'special_requests', 
        'status', 
        'payment_status',
        'total_price', 
        'payment_method', 
        'payment_proof',
        'tracking_number', 
        'courier', 
        'delivery_status', 
        'delivery_note',
        'estimated_delivery', 
        'shipped_date', 
        'delivered_date',
        'shipping_courier',
        'shipping_service',
        'shipping_cost',
        'grand_total',
        'shipping_zone',
        'shipping_estimation'
    ];
    
    protected $casts = [
        'booking_date' => 'date',
        'estimated_delivery' => 'date',
        'shipped_date' => 'date',
        'delivered_date' => 'date',
        'shipping_cost' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    
    // Status badge helper
    public function getDeliveryStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge-warning-premium badge-premium"><i class="fas fa-clock mr-1"></i> Menunggu</span>',
            'processing' => '<span class="badge-info-premium badge-premium"><i class="fas fa-spinner mr-1"></i> Diproses</span>',
            'packing' => '<span class="badge-info-premium badge-premium"><i class="fas fa-box mr-1"></i> Packing</span>',
            'shipping' => '<span class="badge-premium" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;"><i class="fas fa-truck mr-1"></i> Dikirim</span>',
            'delivered' => '<span class="badge-success-premium badge-premium"><i class="fas fa-check-circle mr-1"></i> Selesai</span>',
            'cancelled' => '<span class="badge-danger-premium badge-premium"><i class="fas fa-times-circle mr-1"></i> Dibatalkan</span>',
        ];
        
        return $badges[$this->delivery_status] ?? $badges['pending'];
    }
    
    // Get status progress percentage
    public function getDeliveryProgressAttribute()
    {
        $progress = [
            'pending' => 10,
            'processing' => 25,
            'packing' => 50,
            'shipping' => 75,
            'delivered' => 100,
            'cancelled' => 0,
        ];
        
        return $progress[$this->delivery_status] ?? 0;
    }
}
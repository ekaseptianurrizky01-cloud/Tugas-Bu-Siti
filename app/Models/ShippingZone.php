<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    protected $fillable = [
        'zone_name', 
        'city', 
        'province', 
        'postal_code', 
        'cost', 
        'estimation', 
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'cost' => 'decimal:2'
    ];
    
    public static function getShippingCost($city = null, $province = null, $postalCode = null)
    {
        if ($postalCode) {
            $zone = self::where('postal_code', $postalCode)->where('is_active', true)->first();
            if ($zone) {
                return ['cost' => $zone->cost, 'estimation' => $zone->estimation, 'zone' => $zone->zone_name];
            }
        }
        
        if ($city) {
            $zone = self::where('city', 'like', "%{$city}%")->where('is_active', true)->first();
            if ($zone) {
                return ['cost' => $zone->cost, 'estimation' => $zone->estimation, 'zone' => $zone->zone_name];
            }
        }
        
        if ($province) {
            $zone = self::where('province', 'like', "%{$province}%")->where('is_active', true)->first();
            if ($zone) {
                return ['cost' => $zone->cost, 'estimation' => $zone->estimation, 'zone' => $zone->zone_name];
            }
        }
        
        $default = self::where('zone_name', 'Default')->first();
        if ($default) {
            return ['cost' => $default->cost, 'estimation' => $default->estimation, 'zone' => $default->zone_name];
        }
        
        return ['cost' => 20000, 'estimation' => '3-5 hari', 'zone' => 'Standard'];
    }
}
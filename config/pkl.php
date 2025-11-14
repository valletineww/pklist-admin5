<?php

return [
    'default_radius_m' => env('PKL_DEFAULT_RADIUS_M', 150),
    'late_threshold_min' => env('PKL_LATE_THRESHOLD_MIN', 10),
    
    'roles' => [
        'super_admin' => 'super-admin',
        'admin_prodi' => 'admin-prodi',
        'pl' => 'pl',
        'dosen' => 'dosen',
        'mahasiswa' => 'mahasiswa',
    ],
    
    'attendance_status' => [
        'valid' => 'valid',
        'out_of_area' => 'out_of_area',
        'late' => 'late',
    ],
    
    'approval_entity_types' => [
        'logbook' => 'logbook',
        'week_recap' => 'week_recap',
    ],
    
    'approval_status' => [
        'pending' => 'pending',
        'approved' => 'approved',
        'rejected' => 'rejected',
    ],
];
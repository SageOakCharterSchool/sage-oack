<?php

    $myValues = [
        'tables' => [
            'teacher_students',
            'student_accounts',
            'student_lists',
            //'attendances',
            // 'consolidateds',
            'math_lists',
            'i_ready_math_boys',
            'i_ready_reading_boy_s',
            'easy_cbm_falls',
            'i_ready_math_mid_years',
            'i_ready_reading_mid_years',
            'i_ready_math_eoy_s',
            'i_ready_reading_eoy_s',
            'attendance_elas',
            'attendance_maths',
            'read180_minutes',
            'v_math_minutes',
            'i_ready_reading_minutes',
            'i_ready_math_minutes',
            'caaspps',
            'elstudents',
            'sst_reports',
            'brainpops',
            'tutor',
            /////////////////////
            'easy_cbm_progmons',
            'freckle_minutes',
            'math180_minutes',
            'star_fall_maths',
            'star_fall_readings',
            'star_mid_year_maths',
            'star_mid_year_readings',
            'star_eoy_maths',
            'star_eoy_readings',
            'trans_math_minutes',
        ],
        'noSID' => [

        ]

    ];
    $encryptedFields['student_lists'] = [
        'column_a',
        'column_b',
        'column_g',
        'column_k',
    ];
    $encryptedFields['consolidateds'] = [
        'column_b',
        'column_c',
        'column_g',
    ];
    $encryptedFields['sheet15s'] = [
        'column_a',
        'column_b',
        'column_c',
    ];
    $encryptedFields['math_lists'] = [
        'column_a',
        'column_b',
        'column_g',
    ];
    $encryptedFields['attendance_maths'] = [
        'column_b',
        'column_c',
    ];
    $encryptedFields['attendance_elas'] = [
        'column_b',
        'column_c',
    ];
    $encryptedFields['freckle_minutes'] = [
        'column_a',
    ];


    $encryptedFields['star_fall_maths'] = [
        'column_b',
    ];
    $encryptedFields['star_fall_readings'] = [
        'column_b',
    ];
    $encryptedFields['star_mid_year_maths'] = [
        'column_b',
    ];
    $encryptedFields['star_mid_year_readings'] = [
        'column_b',
    ];
    $encryptedFields['easy_cbm_falls'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['easy_cbm_progmons'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['read180_minutes'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['math180_minutes'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['v_math_minutes'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_math_boys'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_reading_boy_s'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_math_mid_years'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_reading_mid_years'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_math_eoy_s'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_reading_eoy_s'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_math_minutes'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['i_ready_reading_minutes'] = [
        'column_a',
        'column_b',
    ];
    $encryptedFields['caaspps'] = [
        'column_c',
        'column_d',
        'column_e',
    ];
    $encryptedFields['elstudents'] = [
        'column_e',
        'column_f',
        'column_s',
        'column_t',
    ];
    $encryptedFields['sst_reports'] = [
        'column_a',
    ];
    $encryptedFields['student_accounts'] = [
        'column_a',
        'column_b',
        'column_e',
    ];
    $encryptedFields['brainpops'] = [
        'column_a',
        'column_c',
    ];
    $myValues['encryptedFields'] = $encryptedFields;

    return $myValues;

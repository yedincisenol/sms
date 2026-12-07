<?php

return [
    'default_driver' => 'EflatunSms',
    'Mutlucell'      => [
        'request_endpoint' => 'https://smsgw.mutlucell.com/smsgw-ws/sndblkex',
        'username'         => 'username',
        'password'         => 'password',
        // Seconds; 0 waits indefinitely.
        'connect_timeout'  => 0,
        'timeout'          => 0,
    ],
    'EflatunSms' => [
        'request_endpoint' => 'http://panel.eflatunsms.com/httpapi/Send_Sms.aspx',
    ],
    'Iletimerkezi' => [
        'request_endpoint' => 'https://api.iletimerkezi.com/v1/send-sms/get/',
        'username'         => 'username',
        'password'         => 'password',
    ],
    'Verimor' => [
        'request_endpoint' => 'http://sms.verimor.com.tr/v2/send.json',
        'username'         => 'username',
        'password'         => 'password',
    ],
    'Twilio' => [
        'account_sid' => '',
        'auth_token'  => '',
        'from_number' => '',
    ],
];

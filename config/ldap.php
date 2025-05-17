<?php

return [

    'logging' => env('LDAP_LOGGING', false),


    'connections' => [

        'default' => [

            'driver'   => 'ldap', // Choose the LDAP driver (either 'ldap' or 'ad' for Active Directory)
            'host'     => env('LDAP_HOST', 'ldap://your-ad-server.com'), // The AD server's URL
            'port'     => env('LDAP_PORT', 389), // The AD port (default is 389 for non-SSL or 636 for SSL)
            'base_dn'  => env('LDAP_BASE_DN', 'dc=example,dc=com'), // Base DN (Distinguished Name)
            'username' => env('LDAP_USERNAME', 'CN=admin,DC=example,DC=com'), // The admin username to bind to the server
            'password' => env('LDAP_PASSWORD', 'password'), // The password for the above username
            'timeout'  => 5, // Connection timeout



            'auto_connect' => env('LDAP_AUTO_CONNECT', true),
            'connection' => Adldap\Connections\Ldap::class,
            'settings' => [
                'schema' => Adldap\Schemas\ActiveDirectory::class,
                'account_prefix' => env('LDAP_ACCOUNT_PREFIX', ''),
                'account_suffix' => env('LDAP_ACCOUNT_SUFFIX', ''),
                'hosts' => explode(' ', env('LDAP_HOSTS', 'corp-dc1.corp.acme.org corp-dc2.corp.acme.org')),
                'port' => env('LDAP_PORT', 389),
                'timeout' => env('LDAP_TIMEOUT', 5),
                'base_dn' => env('LDAP_BASE_DN', 'dc=corp,dc=acme,dc=org'),
                'username' => env('LDAP_USERNAME', 'username'),
                'password' => env('LDAP_PASSWORD', 'secret'),
                'follow_referrals' => false,
                'use_ssl' => env('LDAP_USE_SSL', false),
                'use_tls' => env('LDAP_USE_TLS', false),

            ],

        ],

    ],

];

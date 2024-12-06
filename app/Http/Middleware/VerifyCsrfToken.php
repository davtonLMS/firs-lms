<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        //
        'login',
        'postcomment',
        'fetchcomment',
        'fetchcomments',
        'likecomment',
        'savepostmedia',
        'saveimage',
        'savereply',
        'saverereply',
        'saveprofileimage',
        'fetchcomments',
        'forumfetchcomments',
        'likecomment/{any}',
        'likepost',
        'forumpostcomment',
        'sendmessage',
        'getmessages',
        'deleteuser',
        'deletechat',
        'getuser',
        'gethrs',
        'sf/savequiz',
        'hr/staff/delete',
        'sf/course/save-progress',
        'sf/course/complete',
        'hr/json/getstaff/{id}',
        'saml2/aad/login',
        'saml2/aad/sls',
        'saml2/aad/acs',
        'saml2/aad/metadata',
        'store-token',
        'send-web-notification',
    ];
}

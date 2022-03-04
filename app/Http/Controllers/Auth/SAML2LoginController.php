<?php

namespace App\Http\Controllers\Auth;

use Aacotroneo\Saml2\Events\Saml2LoginEvent;
use Aacotroneo\Saml2\Saml2Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Aacotroneo\Saml2\Http\Controllers\Saml2Controller;

class SAML2LoginController extends Saml2Controller
{
//    public function metadata(Saml2Auth $saml2Auth)
//    {
/*        $metadata = '<?xml version="1.0" encoding="utf-8"?>';*/
//        $metadata = $metadata.'<EntityDescriptor ID="_b81bd9a7-096b-466d-bb47-d0079732d366" entityID="https://sts.windows.net/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/" xmlns="urn:oasis:names:tc:SAML:2.0:metadata">';
//        $metadata = $metadata.'<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">';
//        $metadata = $metadata.'<SignedInfo><CanonicalizationMethod Algorithm="http://www.w3.org/2001/10/xml-exc-c14n#" />';
//        $metadata = $metadata.'<SignatureMethod Algorithm="http://www.w3.org/2001/04/xmldsig-more#rsa-sha256" />';
//        $metadata = $metadata.'<Reference URI="#_b81bd9a7-096b-466d-bb47-d0079732d366"><Transforms>';
//        $metadata = $metadata.'<Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature" />';
//        $metadata = $metadata.'<Transform Algorithm="http://www.w3.org/2001/10/xml-exc-c14n#" /></Transforms>';
//        $metadata = $metadata.'<DigestMethod Algorithm="http://www.w3.org/2001/04/xmlenc#sha256" />';
//        $metadata = $metadata.'<DigestValue>xFiwShTcspddWzX4JukJ3SrONFzYIeyiD0MZIJLSJ3c=</DigestValue></Reference></SignedInfo>';
//        $metadata = $metadata.'<SignatureValue>c+BjoH07HNumA7qIvMFcVt4ATkjVVTyGB+rFvf3wU0qAX/wLDc3v34StLAFawt0gYz9QYc2kL5e6B6AU7FXVZFNj+oiWPMLXoVhjwRhOy0/J5njY3ILt8XAtxFbNWWk60GAIGgJRUzH2fNjRAnYzSR69q3G38Fjjo8TLomAji7IDqE7kQwZXSzeL84PbRtKr60EUIp3ISnULRf4VdXTRYhPlgmkG0jBt+SlLD9UPtfyFCuyjCqQXdcZbVJeypceLtBNKyrFAlLxisOTXhWQxGggA2j0/WwC2RvpktPYUKAdcrTmEEiDr2I3++ieXL1wZ3rPoGdGiHS0TTEdYBxadRw==</SignatureValue>';
//        $metadata = $metadata.'<KeyInfo><X509Data><X509Certificate>MIIC8DCCAdigAwIBAgIQLlMjV7jNLKxBZY+1ipqwqDANBgkqhkiG9w0BAQsFADA0MTIwMAYDVQQDEylNaWNyb3NvZnQgQXp1cmUgRmVkZXJhdGVkIFNTTyBDZXJ0aWZpY2F0ZTAeFw0yMjAyMTQxNzMyMTRaFw0yNTAyMTQxNzMyMDdaMDQxMjAwBgNVBAMTKU1pY3Jvc29mdCBBenVyZSBGZWRlcmF0ZWQgU1NPIENlcnRpZmljYXRlMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAxs0/TgAkY2Y5y619Oc1OnXbzrngXm9fFi1/PSC7O9f7Ty627/t2GPd511K/3oUsDWfFMpeiV7fHrY/UG7U3FN7fkh7IWGqu1ENuYvnIZUxleBacGDEkJI3+zhmFF7gr7mr7eCVXNW0xtt/ir3VPzfeV9omFGRHx04cx87MjgfcEdKk3x7St05Fj09FbJ3Cpdo/u1/k7rzaaFNE9pD8Gr/kqLhdded7UvwLPNYSfnewaApK/PWMu/DlZsD4UP1WkAqvcMgfNKBpNt4Aiyn4CU74ETb9nNvQeo03QfqIpmkdFn+Nasu/+WeEJKbCYYmrXu2W4jWHpm3Yr7qRL28cu5OQIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQBErhWN6Tv8lngYRA+KqMwquuPZx0x8dyxlTr9QbW+9FUHD8OBoKFlbHose/th+W2uYHkWxiLbKHuUYQDKDzPrM6MQ/be0sPgftV6/0jGre7XzuMqd6ecVZDN+XfHAvGL6UFJdBmZ2Fr7ePz84f00wXna4bBVjpjV1KbVWAuGt0G4yKpaavt2mqF5LOpiwaNPiJFMaJqt/fTMZFtUheoxsxUZJqDgeLjwyTHeOUpc9ZYvXzVfUAUyO1eLXV+TBQZG8Xa33oAwsmqeqy6i1Sbs/G52veMFuc1oAjIombr26zuW/feVjPO9OuEeCBEpkMaA2UwfXi6J2kbe4dr3ii0epU</X509Certificate>';
//        $metadata = $metadata.'</X509Data></KeyInfo></Signature><RoleDescriptor xsi:type="fed:SecurityTokenServiceType" protocolSupportEnumeration="http://docs.oasis-open.org/wsfed/federation/200706" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:fed="http://docs.oasis-open.org/wsfed/federation/200706">';
//        $metadata = $metadata.'<KeyDescriptor use="signing"><KeyInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><X509Data>';
//        $metadata = $metadata.'<X509Certificate>MIIC8DCCAdigAwIBAgIQLlMjV7jNLKxBZY+1ipqwqDANBgkqhkiG9w0BAQsFADA0MTIwMAYDVQQDEylNaWNyb3NvZnQgQXp1cmUgRmVkZXJhdGVkIFNTTyBDZXJ0aWZpY2F0ZTAeFw0yMjAyMTQxNzMyMTRaFw0yNTAyMTQxNzMyMDdaMDQxMjAwBgNVBAMTKU1pY3Jvc29mdCBBenVyZSBGZWRlcmF0ZWQgU1NPIENlcnRpZmljYXRlMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAxs0/TgAkY2Y5y619Oc1OnXbzrngXm9fFi1/PSC7O9f7Ty627/t2GPd511K/3oUsDWfFMpeiV7fHrY/UG7U3FN7fkh7IWGqu1ENuYvnIZUxleBacGDEkJI3+zhmFF7gr7mr7eCVXNW0xtt/ir3VPzfeV9omFGRHx04cx87MjgfcEdKk3x7St05Fj09FbJ3Cpdo/u1/k7rzaaFNE9pD8Gr/kqLhdded7UvwLPNYSfnewaApK/PWMu/DlZsD4UP1WkAqvcMgfNKBpNt4Aiyn4CU74ETb9nNvQeo03QfqIpmkdFn+Nasu/+WeEJKbCYYmrXu2W4jWHpm3Yr7qRL28cu5OQIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQBErhWN6Tv8lngYRA+KqMwquuPZx0x8dyxlTr9QbW+9FUHD8OBoKFlbHose/th+W2uYHkWxiLbKHuUYQDKDzPrM6MQ/be0sPgftV6/0jGre7XzuMqd6ecVZDN+XfHAvGL6UFJdBmZ2Fr7ePz84f00wXna4bBVjpjV1KbVWAuGt0G4yKpaavt2mqF5LOpiwaNPiJFMaJqt/fTMZFtUheoxsxUZJqDgeLjwyTHeOUpc9ZYvXzVfUAUyO1eLXV+TBQZG8Xa33oAwsmqeqy6i1Sbs/G52veMFuc1oAjIombr26zuW/feVjPO9OuEeCBEpkMaA2UwfXi6J2kbe4dr3ii0epU</X509Certificate>';
//        $metadata = $metadata.'</X509Data></KeyInfo></KeyDescriptor><fed:ClaimTypesOffered><auth:ClaimType Uri="http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706">';
//        $metadata = $metadata.'<auth:DisplayName>Name</auth:DisplayName><auth:Description>The mutable display name of the user.</auth:Description></auth:ClaimType>';
//        $metadata = $metadata.'<auth:ClaimType Uri="http://schemas.xmlsoap.org/ws/2005/05/identity/claims/nameidentifier" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706">';
//        $metadata = $metadata.'<auth:DisplayName>Subject</auth:DisplayName><auth:Description>An immutable, globally unique, non-reusable identifier of the user that is unique to the application for which a token is issued.</auth:Description></auth:ClaimType>';
//        $metadata = $metadata.'<auth:ClaimType Uri="http://schemas.xmlsoap.org/ws/2005/05/identity/claims/givenname" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Given Name</auth:DisplayName><auth:Description>First name of the user.</auth:Description>';
//        $metadata = $metadata.'</auth:ClaimType><auth:ClaimType Uri="http://schemas.xmlsoap.org/ws/2005/05/identity/claims/surname" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Surname</auth:DisplayName><auth:Description>Last name of the user.</auth:Description>';
//        $metadata = $metadata.'</auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/identity/claims/displayname" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Display Name</auth:DisplayName><auth:Description>Display name of the user.</auth:Description>';
//        $metadata = $metadata.'</auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/identity/claims/nickname" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Nick Name</auth:DisplayName><auth:Description>Nick name of the user.</auth:Description></auth:ClaimType>';
//        $metadata = $metadata.'<auth:ClaimType Uri="http://schemas.microsoft.com/ws/2008/06/identity/claims/authenticationinstant" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Authentication Instant</auth:DisplayName><auth:Description>The time (UTC) when the user is authenticated to Windows Azure Active Directory.</auth:Description>';
//        $metadata = $metadata.'</auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/ws/2008/06/identity/claims/authenticationmethod" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Authentication Method</auth:DisplayName><auth:Description>The method that Windows Azure Active Directory uses to authenticate users.</auth:Description>';
//        $metadata = $metadata.'</auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/identity/claims/objectidentifier" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>ObjectIdentifier</auth:DisplayName><auth:Description>Primary identifier for the user in the directory. Immutable, globally unique, non-reusable.</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/identity/claims/tenantid" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>TenantId</auth:DisplayName>';
//        $metadata = $metadata."<auth:Description>Identifier for the user's tenant.</auth:Description>";
//        $metadata = $metadata.'</auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/identity/claims/identityprovider" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>IdentityProvider</auth:DisplayName><auth:Description>Identity provider for the user.</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.xmlsoap.org/ws/2005/05/identity/claims/emailaddress" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Email</auth:DisplayName><auth:Description>Email address of the user.</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/ws/2008/06/identity/claims/groups" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Groups</auth:DisplayName><auth:Description>Groups of the user.</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/identity/claims/accesstoken" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>External Access Token</auth:DisplayName><auth:Description>Access token issued by external identity provider.</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/ws/2008/06/identity/claims/expiration" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>External Access Token Expiration</auth:DisplayName><auth:Description>UTC expiration time of access token issued by external identity provider.</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/identity/claims/openid2_id" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>External OpenID 2.0 Identifier</auth:DisplayName><auth:Description>OpenID 2.0 identifier issued by external identity provider.</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/claims/groups.link" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>GroupsOverageClaim</auth:DisplayName>';
//        $metadata = $metadata."<auth:Description>Issued when number of user's group claims exceeds return limit.</auth:Description></auth:ClaimType>";
//        $metadata = $metadata.'<auth:ClaimType Uri="http://schemas.microsoft.com/ws/2008/06/identity/claims/role" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>Role Claim</auth:DisplayName><auth:Description>Roles that the user or Service Principal is attached to</auth:Description></auth:ClaimType><auth:ClaimType Uri="http://schemas.microsoft.com/ws/2008/06/identity/claims/wids" xmlns:auth="http://docs.oasis-open.org/wsfed/authorization/200706"><auth:DisplayName>RoleTemplate Id Claim</auth:DisplayName><auth:Description>Role template id of the Built-in Directory Roles that the user is a member of</auth:Description></auth:ClaimType></fed:ClaimTypesOffered><fed:SecurityTokenServiceEndpoint><wsa:EndpointReference xmlns:wsa="http://www.w3.org/2005/08/addressing"><wsa:Address>https://login.microsoftonline.com/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/wsfed</wsa:Address></wsa:EndpointReference></fed:SecurityTokenServiceEndpoint><fed:PassiveRequestorEndpoint><wsa:EndpointReference xmlns:wsa="http://www.w3.org/2005/08/addressing"><wsa:Address>https://login.microsoftonline.com/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/wsfed</wsa:Address></wsa:EndpointReference></fed:PassiveRequestorEndpoint></RoleDescriptor><RoleDescriptor xsi:type="fed:ApplicationServiceType" protocolSupportEnumeration="http://docs.oasis-open.org/wsfed/federation/200706" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:fed="http://docs.oasis-open.org/wsfed/federation/200706"><KeyDescriptor use="signing"><KeyInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><X509Data><X509Certificate>MIIC8DCCAdigAwIBAgIQLlMjV7jNLKxBZY+1ipqwqDANBgkqhkiG9w0BAQsFADA0MTIwMAYDVQQDEylNaWNyb3NvZnQgQXp1cmUgRmVkZXJhdGVkIFNTTyBDZXJ0aWZpY2F0ZTAeFw0yMjAyMTQxNzMyMTRaFw0yNTAyMTQxNzMyMDdaMDQxMjAwBgNVBAMTKU1pY3Jvc29mdCBBenVyZSBGZWRlcmF0ZWQgU1NPIENlcnRpZmljYXRlMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAxs0/TgAkY2Y5y619Oc1OnXbzrngXm9fFi1/PSC7O9f7Ty627/t2GPd511K/3oUsDWfFMpeiV7fHrY/UG7U3FN7fkh7IWGqu1ENuYvnIZUxleBacGDEkJI3+zhmFF7gr7mr7eCVXNW0xtt/ir3VPzfeV9omFGRHx04cx87MjgfcEdKk3x7St05Fj09FbJ3Cpdo/u1/k7rzaaFNE9pD8Gr/kqLhdded7UvwLPNYSfnewaApK/PWMu/DlZsD4UP1WkAqvcMgfNKBpNt4Aiyn4CU74ETb9nNvQeo03QfqIpmkdFn+Nasu/+WeEJKbCYYmrXu2W4jWHpm3Yr7qRL28cu5OQIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQBErhWN6Tv8lngYRA+KqMwquuPZx0x8dyxlTr9QbW+9FUHD8OBoKFlbHose/th+W2uYHkWxiLbKHuUYQDKDzPrM6MQ/be0sPgftV6/0jGre7XzuMqd6ecVZDN+XfHAvGL6UFJdBmZ2Fr7ePz84f00wXna4bBVjpjV1KbVWAuGt0G4yKpaavt2mqF5LOpiwaNPiJFMaJqt/fTMZFtUheoxsxUZJqDgeLjwyTHeOUpc9ZYvXzVfUAUyO1eLXV+TBQZG8Xa33oAwsmqeqy6i1Sbs/G52veMFuc1oAjIombr26zuW/feVjPO9OuEeCBEpkMaA2UwfXi6J2kbe4dr3ii0epU</X509Certificate></X509Data></KeyInfo></KeyDescriptor><fed:TargetScopes><wsa:EndpointReference xmlns:wsa="http://www.w3.org/2005/08/addressing"><wsa:Address>https://sts.windows.net/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/</wsa:Address></wsa:EndpointReference></fed:TargetScopes><fed:ApplicationServiceEndpoint><wsa:EndpointReference xmlns:wsa="http://www.w3.org/2005/08/addressing"><wsa:Address>https://login.microsoftonline.com/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/wsfed</wsa:Address></wsa:EndpointReference></fed:ApplicationServiceEndpoint><fed:PassiveRequestorEndpoint><wsa:EndpointReference xmlns:wsa="http://www.w3.org/2005/08/addressing"><wsa:Address>https://login.microsoftonline.com/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/wsfed</wsa:Address></wsa:EndpointReference></fed:PassiveRequestorEndpoint></RoleDescriptor><IDPSSODescriptor protocolSupportEnumeration="urn:oasis:names:tc:SAML:2.0:protocol"><KeyDescriptor use="signing"><KeyInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><X509Data><X509Certificate>MIIC8DCCAdigAwIBAgIQLlMjV7jNLKxBZY+1ipqwqDANBgkqhkiG9w0BAQsFADA0MTIwMAYDVQQDEylNaWNyb3NvZnQgQXp1cmUgRmVkZXJhdGVkIFNTTyBDZXJ0aWZpY2F0ZTAeFw0yMjAyMTQxNzMyMTRaFw0yNTAyMTQxNzMyMDdaMDQxMjAwBgNVBAMTKU1pY3Jvc29mdCBBenVyZSBGZWRlcmF0ZWQgU1NPIENlcnRpZmljYXRlMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAxs0/TgAkY2Y5y619Oc1OnXbzrngXm9fFi1/PSC7O9f7Ty627/t2GPd511K/3oUsDWfFMpeiV7fHrY/UG7U3FN7fkh7IWGqu1ENuYvnIZUxleBacGDEkJI3+zhmFF7gr7mr7eCVXNW0xtt/ir3VPzfeV9omFGRHx04cx87MjgfcEdKk3x7St05Fj09FbJ3Cpdo/u1/k7rzaaFNE9pD8Gr/kqLhdded7UvwLPNYSfnewaApK/PWMu/DlZsD4UP1WkAqvcMgfNKBpNt4Aiyn4CU74ETb9nNvQeo03QfqIpmkdFn+Nasu/+WeEJKbCYYmrXu2W4jWHpm3Yr7qRL28cu5OQIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQBErhWN6Tv8lngYRA+KqMwquuPZx0x8dyxlTr9QbW+9FUHD8OBoKFlbHose/th+W2uYHkWxiLbKHuUYQDKDzPrM6MQ/be0sPgftV6/0jGre7XzuMqd6ecVZDN+XfHAvGL6UFJdBmZ2Fr7ePz84f00wXna4bBVjpjV1KbVWAuGt0G4yKpaavt2mqF5LOpiwaNPiJFMaJqt/fTMZFtUheoxsxUZJqDgeLjwyTHeOUpc9ZYvXzVfUAUyO1eLXV+TBQZG8Xa33oAwsmqeqy6i1Sbs/G52veMFuc1oAjIombr26zuW/feVjPO9OuEeCBEpkMaA2UwfXi6J2kbe4dr3ii0epU</X509Certificate></X509Data></KeyInfo></KeyDescriptor><SingleLogoutService Binding="urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect" Location="https://login.microsoftonline.com/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/saml2" /><SingleSignOnService Binding="urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect" Location="https://login.microsoftonline.com/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/saml2" /><SingleSignOnService Binding="urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST" Location="https://login.microsoftonline.com/1c3b06c3-5c40-4e52-bb79-f3fdf2d9ae66/saml2" /></IDPSSODescriptor></EntityDescriptor>';
//
//        return response($metadata, 200, ['Content-Type' => 'text/xml']);
//    }


    public function login(Saml2Auth $saml2Auth)
    {
        $loginRedirect = 'dashboard'; // Determine redirect URL
        $saml2Auth->login(config('saml2_settings.loginRoute'))->with('error','Login sso found');
//        $this->saml2Auth->login($loginRedirect)
        dd("login");
//        $loginRedirect = '...'; // Determine redirect URL
//        $this->saml2Auth->login($loginRedirect);
//        $saml2Auth->login(config('saml2_settings.loginRoute'));
    }
//
//    public function acs(Saml2Auth $saml2Auth, $idpName)
//    {
//        $errors = $saml2Auth->acs();
//
//        if (!empty($errors)) {
//            logger()->error('Saml2 error_detail', ['error' => $saml2Auth->getLastErrorReason()]);
//            session()->flash('saml2_error_detail', [$saml2Auth->getLastErrorReason()]);
//
//            logger()->error('Saml2 error', $errors);
//            session()->flash('saml2_error', $errors);
//            return redirect(config('saml2_settings.errorRoute'));
//        }
//        $user = $saml2Auth->getSaml2User();
//
//        event(new Saml2LoginEvent($idpName, $user, $saml2Auth));
//
//        $redirectUrl = $user->getIntendedUrl();
//
//        if ($redirectUrl !== null) {
//            return redirect($redirectUrl);
//        } else {
//
//            return redirect(config('saml2_settings.loginRoute'));
//        }
//    }
//
//    public function sls(Saml2Auth $saml2Auth, $idpName)
//    {
//        $errors = $saml2Auth->sls($idpName, config('saml2_settings.retrieveParametersFromServer'));
//        if (!empty($errors)) {
//            logger()->error('Saml2 error', $errors);
//            session()->flash('saml2_error', $errors);
//            throw new \Exception("Could not log out");
//        }
//
//        return redirect(config('saml2_settings.logoutRoute')); //may be set a configurable default
//    }
//
//    public function logout(Saml2Auth $saml2Auth, Request $request)
//    {
//        $returnTo = $request->query('returnTo');
//        $sessionIndex = $request->query('sessionIndex');
//        $nameId = $request->query('nameId');
//        $saml2Auth->logout($returnTo, $nameId, $sessionIndex); //will actually end up in the sls endpoint
//        //does not return
//    }

}

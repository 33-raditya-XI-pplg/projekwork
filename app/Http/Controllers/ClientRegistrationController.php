<?php

namespace App\Http\Controllers;

use App\Mail\MailSender;
use App\Models\OauthClient;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Client;
use Illuminate\Support\Facades\Validator;

class ClientRegistrationController extends Controller
{
    public function index()
    {
        $clients = OauthClient::where('revoked', 0)->get();
        // dd($clients);
        return view('admin.sso-client.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'email' => 'required|email|unique:oauth_clients,email',
            'name' => 'required|string',
            'redirect' => 'required|url',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'error' => $validated->errors()
            ], 422);
        }

        $secret = Str::random(40);

        $client = Client::create([
            'email' => $request->email,
            'name' => $request->name,
            'secret' => bcrypt($secret),
            'redirect' => $request->redirect,
            'personal_access_client' => 0,
            'password_client' => 0,
            'revoked' => 0,
        ]);

        Mail::to($request->email)->send(new MailSender("MTC SSO Client Secret Information", 'admin.sso-client.secret', ['secret' => $secret, 'client' => $client]));

        return response()->json($client, 201);
    }

    public function destroy($client_id)
    {
        $client = Client::findOrFail($client_id);
        $email = $client->email;
        $client->delete();

        Mail::to($email)->send(new MailSender("MTC SSO Client Secret Information", 'admin.sso-client.secret-delete', []));

        return response()->json(null, 204);
    }
}

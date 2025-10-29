<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Google_Client;
use Google_Service_Gmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class GmailController extends Controller
{
    public function connect()
    {
       
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT'));
        $client->addScope(Google_Service_Gmail::GMAIL_READONLY);
        $client->setAccessType('offline');

        return redirect($client->createAuthUrl());
    }

    public function callback()
    {
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT'));

        $token = $client->fetchAccessTokenWithAuthCode(request('code'));

        if (isset($token['error'])) {
            return redirect('/connect/gmail')->with('error', 'Google Auth Failed: ' . $token['error_description'] ?? 'Unknown error');
        }

        $gmail = new \Google_Service_Gmail($client);
        $profile = $gmail->users->getProfile('me');

        Session::put('gmail_token', $token);
        Session::put('user_email', $profile->getEmailAddress());

        return redirect('/gmail/messages');
    }


    public function listMessages(Request $request)
    {
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT'));
        $client->setAccessToken(Session::get('gmail_token'));

        $gmail = new Google_Service_Gmail($client);
        $user = 'me';

        $optParams = [
            'labelIds' => 'INBOX',
            'maxResults' => 50,
        ];

        $messagesList = $gmail->users_messages->listUsersMessages($user, $optParams);
        $messages = $messagesList->getMessages();

        $emails = [];

        if ($messages) {
            foreach ($messages as $message) {
                $msg = $gmail->users_messages->get('me', $message->getId());
                $payload = $msg->getPayload();
                $headers = collect($payload->getHeaders());
                $labelIds = $msg->getLabelIds();

                $subject = optional($headers->firstWhere('name', 'Subject'))->value ?? '';
                $from = optional($headers->firstWhere('name', 'From'))->value ?? '';
                $date = optional($headers->firstWhere('name', 'Date'))->value ?? '';

                $body = '';
                $parts = $payload->getParts();

                if ($parts) {
                    foreach ($parts as $part) {
                        if ($part->getMimeType() === 'text/plain') {
                            $bodyData = $part->getBody()->getData();
                            $body = base64_decode(strtr($bodyData, '-_', '+/'));
                            break;
                        }
                    }
                } else {
                    $bodyData = $payload->getBody()->getData();
                    if ($bodyData) {
                        $body = base64_decode(strtr($bodyData, '-_', '+/'));
                    }
                }

                $emails[] = [
                    'id' => $message->getId(),
                    'subject' => $subject,
                    'from' => $from,
                    'date' => $date,
                    'body' => $body,
                    'unread' => in_array('UNREAD', $labelIds),
                ];
            }
        }

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $pagedEmails = array_slice($emails, ($currentPage - 1) * $perPage, $perPage);
        $emailsPaginated = new LengthAwarePaginator(
            $pagedEmails,
            count($emails),
            $perPage,
            $currentPage,
            ['path' => $request->url()]
        );

        $userEmail = Session::get('user_email');

        return view('users.gmail.inbox', [
            'emails' => $emailsPaginated,
            'userEmail' => $userEmail,
        ]);
    }

  public function showMessage($id)
    {
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT'));
        $client->setAccessToken(Session::get('gmail_token'));
    
        $gmail = new Google_Service_Gmail($client);
    
        $message = $gmail->users_messages->get('me', $id, ['format' => 'full']);
        $payload = $message->getPayload();
        $headers = $payload->getHeaders();
        $labelIds = $message->getLabelIds();
    
        $emailData = [
            'id' => $message->getId(),
            'subject' => '',
            'from' => '',
            'date' => '',
            'body' => '',
            'unread' => in_array('UNREAD', $labelIds),
            'attachments' => []  
        ];
    
        foreach ($headers as $header) {
            switch ($header->getName()) {
                case 'Subject':
                    $emailData['subject'] = $header->getValue();
                    break;
                case 'From':
                    $emailData['from'] = $header->getValue();
                    break;
                case 'Date':
                    $emailData['date'] = $header->getValue();
                    break;
            }
        }
    
        $parts = $payload->getParts();
        $body = '';
    
        if ($parts) {
            foreach ($parts as $part) {
        
                if ($part->getMimeType() === 'text/html') {
                    $bodyData = $part->getBody()->getData();
                    $body = base64_decode(strtr($bodyData, '-_', '+/'));
                }
    
                if (!empty($part->getFilename())) {
                    $attachmentId = $part->getBody()->getAttachmentId();
                    $attachment = $gmail->users_messages_attachments->get('me', $id, $attachmentId);
    
                    $data = strtr($attachment->getData(), ['-' => '+', '_' => '/']);
                    $fileData = base64_decode($data);
    
                    $fileName = $part->getFilename();
                    $filePath = public_path('templates/attachments/' . $fileName);
    
                    file_put_contents($filePath, $fileData);
    
                    $emailData['attachments'][] = [
                        'filename' => $fileName,
                        'path' => asset('public/templates/attachments/' . $fileName)
                    ];
                }
            }
        } else {
            $bodyData = $payload->getBody()->getData();
            $body = base64_decode(strtr($bodyData, '-_', '+/'));
        }
    
        $emailData['body'] = $body;
        $userEmail = Session::get('user_email');
    
        return view('users.gmail.show', compact('emailData', 'userEmail'));
    }


    public function search(Request $request)
    {
        $query = $request->input('query');

        if (!$query || strlen($query) < 2) {
            return response()->json(['html' => '<div class="text-center p-3">Please enter a valid search keyword.</div>']);
        }

        try {
            $client = new Google_Client();
            $client->setAccessToken(Session::get('gmail_token'));

            $service = new Google_Service_Gmail($client);

            $response = $service->users_messages->listUsersMessages('me', ['q' => $query]);

            $emails = [];

            if ($response->getMessages()) {
                foreach ($response->getMessages() as $msg) {
                    $message = $service->users_messages->get('me', $msg->getId(), ['format' => 'full']);
                    $payload = $message->getPayload();
                    $headers = $payload->getHeaders();
                    $labelIds = $message->getLabelIds();

                    $email = [
                        'id' => $message->getId(),
                        'subject' => '',
                        'from' => '',
                        'date' => '',
                        'body' => '',
                        'unread' => in_array('UNREAD', $labelIds),
                    ];

                    foreach ($headers as $header) {
                        if ($header->getName() === 'Subject') $email['subject'] = $header->getValue();
                        if ($header->getName() === 'From') $email['from'] = $header->getValue();
                        if ($header->getName() === 'Date') $email['date'] = $header->getValue();
                    }

                    // Extract plain text body
                    $body = '';
                    $parts = $payload->getParts();
                    if ($parts) {
                        foreach ($parts as $part) {
                            if ($part->getMimeType() === 'text/plain') {
                                $data = $part->getBody()->getData();
                                $body = base64_decode(strtr($data, '-_', '+/'));
                                break;
                            }
                        }
                    } else {
                        $data = $payload->getBody()->getData();
                        $body = base64_decode(strtr($data, '-_', '+/'));
                    }

                    $email['body'] = $body;
                    $emails[] = $email;
                }
            }

            $html = view('users.gmail.search-inbox', compact('emails'))->render();

            return response()->json(['html' => $html]);
        } catch (\Exception $e) {
            return response()->json([
                'html' => '<div class="text-danger text-center p-3">Error: ' . $e->getMessage() . '</div>'
            ]);
        }
    }
    
    public function inbox()
    {
        try {
            $client = new Google_Client();
            $client->setAccessToken(Session::get('gmail_token'));

            $service = new \Google_Service_Gmail($client);
            $response = $service->users_messages->listUsersMessages('me');

            $emails = [];

            if ($response->getMessages()) {
                foreach ($response->getMessages() as $msg) {
                    $message = $service->users_messages->get('me', $msg->getId(), ['format' => 'full']);
                    $payload = $message->getPayload();
                    $headers = $payload->getHeaders();
                    $labelIds = $message->getLabelIds();

                    $email = [
                        'id' => $message->getId(),
                        'subject' => '',
                        'from' => '',
                        'date' => '',
                        'body' => '',
                        'unread' => in_array('UNREAD', $labelIds),
                    ];

                    foreach ($headers as $header) {
                        if ($header->getName() === 'Subject') $email['subject'] = $header->getValue();
                        if ($header->getName() === 'From') $email['from'] = $header->getValue();
                        if ($header->getName() === 'Date') $email['date'] = $header->getValue();
                    }

                    $body = '';
                    $parts = $payload->getParts();
                    if ($parts) {
                        foreach ($parts as $part) {
                            if ($part->getMimeType() === 'text/plain') {
                                $data = $part->getBody()->getData();
                                $body = base64_decode(strtr($data, '-_', '+/'));
                                break;
                            }
                        }
                    } else {
                        $data = $payload->getBody()->getData();
                        $body = base64_decode(strtr($data, '-_', '+/'));
                    }

                    $email['body'] = $body;
                    $emails[] = $email;
                }
            }

            $html = view('users.gmail.search-inbox', compact('emails'))->render();
            return response()->json(['html' => $html]);
        } catch (\Exception $e) {
            return response()->json([
                'html' => '<div class="text-danger text-center p-3">Error: ' . $e->getMessage() . '</div>'
            ]);
        }
    }
}

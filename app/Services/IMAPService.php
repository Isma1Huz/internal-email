<?php

namespace App\Services;

use Webklex\IMAP\ClientManager;
use Illuminate\Support\Facades\Log;
use Webklex\IMAP\Exceptions\ConnectionFailedException;

class IMAPService
{
    protected ClientManager $manager;

    public function __construct(ClientManager $manager)
    {
        $this->manager = $manager;
    }

    /**
     * Connect to the IMAP server using the given user credentials.
     *
     * @param \App\Models\User $user
     * @return \Webklex\IMAP\Client|null
     */
    public function connectForUser($user)
    {
        $options = [
            'host'          => config('imap.default.host'),
            'port'          => config('imap.default.port'),
            'encryption'    => config('imap.default.encryption'),
            'validate_cert' => config('imap.default.validate_cert'),
            'username'      => $user->mail_username,
            'password'      => $user->mail_password, // decrypted automatically
            'protocol'      => 'imap',
        ];

        try {
            $client = $this->manager->make($options);
            $client->connect();
            return $client;
        } catch (ConnectionFailedException $e) {
            Log::error("IMAP connection failed for user {$user->id}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Fetch new messages for a user (default: all messages in INBOX)
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Support\Collection
     */
    public function fetchNewMessages($user)
    {
        $client = $this->connectForUser($user);
        if (!$client) return collect();

        try {
            $folder = $client->getFolder('INBOX');
            $messages = $folder->query()->all()->get();
            return $messages;
        } catch (\Exception $e) {
            Log::error("Failed to fetch messages for user {$user->id}: " . $e->getMessage());
            return collect();
        }
    }
}

<?php

namespace App\Support\Websockets;

use Illuminate\Support\Facades\Log;

class WebsocketsManager
{
    private $ws;
    private $toUsers;
    private $from;
    private $event;
    private $data;
    
    public function __construct()
    {
        $this->ws = env('WS_HOST');
    }

    public function toUsers(array $toUsers)
    {
        $this->toUsers = $toUsers;
        return $this;
    }

    public function event($event)
    {
        $this->event = $event;
        return $this;
    }

    public function setData($data)
    {
        $this->data = $data;
        return $this;
    }

    private function wsUrl()
    {
        $array = [
            'appKey' => env('WS_APP_KEY'),
            'wsKey'  => env('WS_KEY'),
        ];

        $res = [];
        foreach($array as $key => $value) {
            $res[] = sprintf('%s=%s', $key, $value);
        }

        return sprintf('%s?%s', $this->ws, implode('&', $res));
    }

    public function send($message = '', $title = '')
    {
        if(config('app.env') == 'testing') {
            return;
        }
        
        $array = [
            'event'     => $this->event,
        ];

        if($message) {
            $array['message'] = $message;
        }

        if($title) {
            $array['title'] = $title;
        }

        if(null !== $this->data) {
            $array['data'] = $this->data;
        }

        // direct use toUsers[]
        if(null !== $this->toUsers && $this->toUsers) {

            foreach ($this->toUsers as $user_id) {
                $array['to'][] = (int) $user_id;
            }

        }

        $this->push(json_encode($array));
    }

    /**
     * pawl ratchet
     */
    private function push($msg)
    {
        $loop = \React\EventLoop\Factory::create();
        $connector = new \Ratchet\Client\Connector($loop);

        $connector($this->wsUrl())
            ->then(function(\Ratchet\Client\WebSocket $conn) use ($msg) {

                $conn->send($msg);
                $conn->close();

            }, function(\Exception $e) use ($loop) {
                //echo "Could not connect: {$e->getMessage()}\n";
                $loop->stop();
            });

        $loop->run();
    }
}
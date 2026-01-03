<?php

interface Notifier {
    public function notify (
        $user, $msg
    );
}

class EmailNotifier implements Notifier {
    public function notify($user, $msg)
    {
        echo 'email has been sent';
    }
}

class PushNotifier implements Notifier {
    public function notify($user, $msg)
    {
        echo 'push has been sent';
    }
}

class NotificationHandler {
    public function __construct(private $n = Notifier){}
    

    public function send($user, $msg) {
        return $this->n->notify($user, $msg);
    }
}

(new NotificationHandler((new EmailNotifier())))->notify();
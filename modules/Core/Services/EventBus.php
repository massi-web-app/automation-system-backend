<?php

namespace Modules\Core\Services;

use Modules\Core\Contracts\EventSubscriberInterface;

class EventBus
{
    protected array $subscribers = [];
    protected array $middlewares = [];

    public function subscribe(EventSubscriberInterface $subscriber): void
    {
        foreach ($subscriber::subscribedTo() as $eventClass => $handlerMethod) {
            $this->subscribers[$eventClass][] = [$subscriber, $handlerMethod];
        }
    }

    public function addMiddleware(callable $middleware): void
    {
        $this->middlewares[] = $middleware;
    }

    public function dispatch(object $event): void
    {
        $pipeline = array_reduce(
            array_reverse($this->middlewares),
            fn($next, $middleware) => fn($event) => $middleware($event, $next),
            fn($event) => $this->handle($event)
        );

        $pipeline($event);
    }

    protected function handle(object $event): void
    {
        $eventClass = get_class($event);

        foreach ($this->subscribers[$eventClass] ?? [] as [$subscriber, $method]) {
            $subscriber->$method($event);
        }
    }

}

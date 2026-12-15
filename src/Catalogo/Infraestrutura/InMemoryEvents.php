<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura;

use Ingressos\Catalogo\Dominio\Event;
use Ingressos\Catalogo\Dominio\Events;
use Ingressos\Catalogo\Dominio\Place;
use Ingressos\Catalogo\Dominio\Sector;
use Ingressos\Catalogo\Dominio\Session;
use Ingressos\Catalogo\Dominio\SessionStatus;

final class InMemoryEvents implements Events
{
    private const EVENTS = [
        1 => [
            'name' => 'Apresentação do Manoel gomes',
            'place' => ['Centro de eventos', 'Santo Antonio'],
            'sessions' => [
                1 => ['date' => '2027-01-01 02:00', 'status' => SessionStatus::OnSale, 'sectors' => ['camarote' => 25000, 'pista' => 7000]],
                2 => ['date' => '2027-01-02 21:00', 'status' => SessionStatus::OnSale, 'sectors' => ['camarote' => 25000, 'pista' => 7000]],
            ],
        ],
        2 => [
            'name' => 'Confraternização - Empresa',
            'place' => ['Centro de eventos - Nova Acreúna', 'Acreúna'],
            'sessions' => [
                3 => ['date' => '2026-12-11 20:30', 'status' => SessionStatus::Closed, 'sectors' => ['camarote' => 50000, 'pista' => 9000]],
                4 => ['date' => '2026-12-18 20:30', 'status' => SessionStatus::OnSale, 'sectors' => ['camarote' => 50000, 'pista' => 9000]],
            ],
        ],
        3 => [
            'name' => 'Show Pedra Leticia',
            'place' => ['Goiania Arena', 'Goiania'],
            'sessions' => [
                5 => ['date' => '2027-02-24 21:00', 'status' => SessionStatus::SoldOut, 'sectors' => ['camarote' => 35000, 'pista' => 9000]],
                6 => ['date' => '2027-02-25 21:00', 'status' => SessionStatus::OnSale, 'sectors' => ['camarote' => 35000, 'pista' => 9000]],
            ],
        ],
    ];

    public function all(): array
    {
        $events = [];

        foreach (array_keys(self::EVENTS) as $id) {
            $events[] = $this->toEvent($id);
        }

        return $events;
    }

    public function find(int $id): ?Event
    {
        if (!isset(self::EVENTS[$id])) {
            return null;
        }

        return $this->toEvent($id);
    }

    public function findSession(int $id): ?Session
    {
        foreach ($this->all() as $event) {
            foreach ($event->sessions as $session) {
                if ($session->id === $id) {
                    return $session;
                }
            }
        }

        return null;
    }

    private function toEvent(int $id): Event
    {
        $data = self::EVENTS[$id];
        $sessions = [];

        foreach ($data['sessions'] as $sessionId => $session) {
            $sectors = [];

            foreach ($session['sectors'] as $name => $price) {
                $sectors[] = new Sector($name, $price);
            }

            $sessions[] = new Session(
                $sessionId,
                new \DateTimeImmutable($session['date']),
                $session['status'],
                $sectors,
            );
        }

        return new Event(
            $id,
            $data['name'],
            new Place($data['place'][0], $data['place'][1]),
            $sessions,
        );
    }
}

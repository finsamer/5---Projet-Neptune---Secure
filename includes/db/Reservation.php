<?php

namespace db;

class Reservation
{
    public int $id;
    public int $user_id;
    public int $room_id;
    public string $checkin_date;
    public string $checkout_date;
    public int $nb_children;
    public int $nb_students;
    public int $nb_adults;
    public string $status;
    public float $pricetol;


    public function __construct(int $id, int $user_id, int $room_id, string $checkin_date, string $checkout_date, int $nb_children, int $nb_students, int $nb_adults,float $pricetol, string $status,)
    {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->room_id = $room_id;
        $this->checkin_date = $checkin_date;
        $this->checkout_date = $checkout_date;
        $this->nb_children = $nb_children;
        $this->nb_students = $nb_students;
        $this->nb_adults = $nb_adults;
        $this->pricetol = $pricetol;
        $this->status = $status;
    }
}

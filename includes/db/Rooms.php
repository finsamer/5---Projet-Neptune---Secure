<?php

namespace db;

class Rooms
{
    public int $id;
    public string $category;
    public string $urlImg1;
    public string $urlImg2;
    public string $urlImg3;
    public string $description;
    public float $price;
    public bool $douche;
    public bool $baignoire;
    public bool $piscine;
    public bool $cuisine;
    public bool $jacuzzi;
    public bool $salon;
    public bool $terrasse;
    public bool $wifi;
    public bool $tv;
    public int $superficie;

    public function __construct(
        int $id,
        string $category,
        string $urlImg1,
        string $urlImg2,
        string $urlImg3,
        string $description,
        float $price,
        bool $douche,
        bool $baignoire,
        bool $piscine,
        bool $cuisine,
        bool $jacuzzi,
        bool $salon,
        bool $terrasse,
        bool $wifi,
        bool $tv,
        int $superficie
    ) {
        $this->id = $id;
        $this->category = $category;
        $this->urlImg1 = $urlImg1;
        $this->urlImg2 = $urlImg2;
        $this->urlImg3 = $urlImg3;
        $this->description = $description;
        $this->price = $price;
        $this->douche = $douche;
        $this->baignoire = $baignoire;
        $this->piscine = $piscine;
        $this->cuisine = $cuisine;
        $this->jacuzzi = $jacuzzi;
        $this->salon = $salon;
        $this->terrasse = $terrasse;
        $this->wifi = $wifi;
        $this->tv = $tv;
        $this->superficie = $superficie;
    }

    public function getId(): int
    {
        return $this->id;
    }
}

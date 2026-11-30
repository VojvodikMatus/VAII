<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Používateľ aplikácie. Implementuje IIdentity, aby ho framework mohol po prihlásení uložiť do session ako identitu
 * (postup podľa wiki frameworku, kapitola 25 – Autentifikácia; doplnené s pomocou AI (Claude)).
 */
class User extends Model implements IIdentity
{
    public const ROLE_PATIENT = 'patient';
    public const ROLE_DOCTOR = 'doctor';
    public const ROLE_ADMIN = 'admin';

    /** Názvy rolí na zobrazenie */
    public const ROLE_LABELS = [
        self::ROLE_PATIENT => 'pacient',
        self::ROLE_DOCTOR => 'lekár',
        self::ROLE_ADMIN => 'administrátor',
    ];

    protected ?int $id = null;
    protected ?string $firstName = null;
    protected ?string $lastName = null;
    protected ?string $photo = null;
    protected ?string $role = 'patient'; // Default role is 'patient'
    protected ?string $phone = null;
    protected ?string $email = null;
    protected ?string $password = null;
    protected ?string $createdAt = null;
    protected ?string $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): void
    {
        $this->photo = $photo;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): void
    {
        $this->role = $role;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    public function getFullName(): ?string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    /**
     * Meno prihláseného používateľa – metóda vyžadovaná rozhraním IIdentity (framework ju volá cez $user->getName()).
     */
    public function getName(): string
    {
        return $this->getFullName();
    }

    /**
     * Iniciály pre avatar, napr. "JN".
     */
    public function getInitials(): string
    {
        return mb_substr((string)$this->firstName, 0, 1) . mb_substr((string)$this->lastName, 0, 1);
    }

    public function save(): void
    {
        $now = date('Y-m-d H:i:s');
        $this->createdAt ??= $now;
        $this->updatedAt = $now;
        parent::save();
    }





}
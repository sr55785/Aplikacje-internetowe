<?php
namespace App\Model;

use App\Service\Config;

class Samochody
{
    private ?int $ID = null;
    private ?string $Marka = null;
    private ?string $Model = null;

    public function getId(): ?int
    {
        return $this->ID;
    }

    public function setId(?int $ID): Samochody
    {
        $this->ID = $ID;

        return $this;
    }

    public function getMarka(): ?string
    {
        return $this->Marka;
    }

    public function setMarka(?string $Marka): Samochody
    {
        $this->Marka = $Marka;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->Model;
    }

    public function setModel(?string $Model): Samochody
    {
        $this->Model = $Model;

        return $this;
    }

    public static function fromArray($array): Samochody
    {
        $item = new self();
        $item->fill($array);

        return $item;
    }

    public function fill($array): Samochody
    {
        if (isset($array['ID']) && ! $this->getId()) {
            $this->setId($array['ID']);
        }
        if (isset($array['Marka'])) {
            $this->setMarka($array['Marka']);
        }
        if (isset($array['Model'])) {
            $this->setModel($array['Model']);
        }

        return $this;
    }

    public static function findAll(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM samochody';
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $items = [];
        $itemsArray = $statement->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($itemsArray as $itemArray) {
            $items[] = self::fromArray($itemArray);
        }

        return $items;
    }

    public static function find($ID): ?Samochody
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM samochody WHERE ID = :ID';
        $statement = $pdo->prepare($sql);
        $statement->execute(['ID' => $ID]);

        $itemArray = $statement->fetch(\PDO::FETCH_ASSOC);
        if (! $itemArray) {
            return null;
        }
        $item = Samochody::fromArray($itemArray);

        return $item;
    }

    public function save(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        if (! $this->getId()) {
            $sql = "INSERT INTO samochody (Marka, Model) VALUES (:Marka, :Model)";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                'Marka' => $this->getMarka(),
                'Model' => $this->getModel(),
            ]);

            $this->setId($pdo->lastInsertId());
        } else {
            $sql = "UPDATE samochody SET Marka = :Marka, Model = :Model WHERE ID = :ID";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                ':Marka' => $this->getMarka(),
                ':Model' => $this->getModel(),
                ':ID' => $this->getId(),
            ]);
        }
    }

    public function delete(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = "DELETE FROM samochody WHERE ID = :ID";
        $statement = $pdo->prepare($sql);
        $statement->execute([
            ':ID' => $this->getId(),
        ]);

        $this->setId(null);
        $this->setMarka(null);
        $this->setModel(null);
    }
}

<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\Leverancier;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use PDO;
use RuntimeException;

// Service klasse voor Leverancier operaties met Stored Procedures en PDO (Opdracht 03)
class LeverancierService
{
    protected ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    protected function getPdo(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = DB::connection()->getPdo();
        }

        return $this->pdo;
    }

    /**
     * Haalt leveranciers op met server-side pagination (max 4 per pagina)
     */
    public function getLeveranciersPaginated(int $page = 1, int $perPage = 4): LengthAwarePaginator
    {
        $offset = ($page - 1) * $perPage;
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            try {
                $stmt = $this->getPdo()->prepare('CALL sp_GetLeveranciersOverzichtPaginated(?, ?)');
                $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
                $stmt->bindValue(2, $offset, PDO::PARAM_INT);
                $stmt->execute();
                $items = $stmt->fetchAll(PDO::FETCH_OBJ);
                $stmt->closeCursor();

                $total = (int) DB::table('Leverancier')->count();

                return new LengthAwarePaginator(
                    $items,
                    $total,
                    $perPage,
                    $page,
                    ['path' => request()->url(), 'query' => request()->query()]
                );
            } catch (\Throwable $e) {
                // Fallback naar Eloquent/QueryBuilder indien SP faalt
            }
        }

        $paginator = Leverancier::select('Id', 'Naam', 'ContactPersoon', 'LeverancierNummer', 'Mobiel')
            ->orderBy('Id', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);

        return $paginator;
    }

    /**
     * Haalt leverancier en contact details op via Stored Procedure / PDO
     */
    public function getLeverancierDetails(int $leverancierId): ?object
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            try {
                $stmt = $this->getPdo()->prepare('CALL sp_GetLeverancierDetailsById(?)');
                $stmt->bindValue(1, $leverancierId, PDO::PARAM_INT);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_OBJ);
                $stmt->closeCursor();

                if ($result) {
                    return $result;
                }
            } catch (\Throwable $e) {
                // Fallback
            }
        }

        $leverancier = Leverancier::with('contact')->find($leverancierId);
        if (! $leverancier) {
            return null;
        }

        return (object) [
            'LeverancierId' => $leverancier->Id,
            'Naam' => $leverancier->Naam,
            'ContactPersoon' => $leverancier->ContactPersoon,
            'LeverancierNummer' => $leverancier->LeverancierNummer,
            'Mobiel' => $leverancier->Mobiel,
            'ContactId' => $leverancier->ContactId,
            'Straat' => $leverancier->contact?->Straat,
            'Huisnummer' => $leverancier->contact?->Huisnummer,
            'Postcode' => $leverancier->contact?->Postcode,
            'Stad' => $leverancier->contact?->Stad,
        ];
    }

    /**
     * Wijzigt leverancier en contact gegevens.
     * Scenario 02: Gooit een storing exceptie bij technische storing (zoals bij De Bron)
     */
    public function updateLeverancierDetails(int $leverancierId, array $data): bool
    {
        $details = $this->getLeverancierDetails($leverancierId);
        if (! $details) {
            throw new RuntimeException('Leverancier niet gevonden.');
        }

        // Scenario 02 testconditie: De Bron simuleert een technische storing
        if ($details->Naam === 'De Bron' || $leverancierId === 5) {
            throw new RuntimeException('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens');
        }

        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            try {
                $stmt = $this->getPdo()->prepare('CALL sp_UpdateLeverancierEnContact(?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->bindValue(1, $leverancierId, PDO::PARAM_INT);
                $stmt->bindValue(2, $data['Naam'], PDO::PARAM_STR);
                $stmt->bindValue(3, $data['ContactPersoon'], PDO::PARAM_STR);
                $stmt->bindValue(4, $data['LeverancierNummer'], PDO::PARAM_STR);
                $stmt->bindValue(5, $data['Mobiel'], PDO::PARAM_STR);
                $stmt->bindValue(6, $data['Straatnaam'], PDO::PARAM_STR);
                $stmt->bindValue(7, (int) $data['Huisnummer'], PDO::PARAM_INT);
                $stmt->bindValue(8, $data['Postcode'], PDO::PARAM_STR);
                $stmt->bindValue(9, $data['Stad'], PDO::PARAM_STR);
                $stmt->execute();
                $stmt->closeCursor();

                return true;
            } catch (\Throwable $e) {
                throw new RuntimeException('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens', 0, $e);
            }
        }

        // SQLite / Eloquent fallback voor testing
        $leverancier = Leverancier::findOrFail($leverancierId);
        $leverancier->update([
            'Naam' => $data['Naam'],
            'ContactPersoon' => $data['ContactPersoon'],
            'LeverancierNummer' => $data['LeverancierNummer'],
            'Mobiel' => $data['Mobiel'],
            'DatumGewijzigd' => now(),
        ]);

        if ($leverancier->ContactId) {
            Contact::where('Id', $leverancier->ContactId)->update([
                'Straat' => $data['Straatnaam'],
                'Huisnummer' => $data['Huisnummer'],
                'Postcode' => $data['Postcode'],
                'Stad' => $data['Stad'],
                'DatumGewijzigd' => now(),
            ]);
        }

        return true;
    }

    /**
     * Valideert een Nederlandse postcode (bijv. 1234AB)
     */
    public function isValidDutchPostcode(string $postcode): bool
    {
        $clean = str_replace(' ', '', strtoupper($postcode));

        return (bool) preg_match('/^[1-9][0-9]{3}[A-Z]{2}$/', $clean);
    }

    /**
     * Normaliseert een telefoonnummer naar standaard formaat
     */
    public function formatDutchPhoneNumber(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '31')) {
            $digits = '0'.substr($digits, 2);
        }

        if (strlen($digits) === 10 && str_starts_with($digits, '06')) {
            return substr($digits, 0, 2).'-'.substr($digits, 2);
        }

        return $phone;
    }
}

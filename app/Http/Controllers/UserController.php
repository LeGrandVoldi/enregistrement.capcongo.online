<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserController extends Controller
{
    public function recoverIdentifier(Request $request)
    {
        $data = $request->validate([
            'postnom'       => ['required', 'string', 'max:255'],
            'date_naissance' => ['required', 'date'],
            'phone'         => ['required', 'string', 'max:30'],
        ]);

        $searchPostnom = $this->normalizeText($data['postnom']);
        $searchDate    = Carbon::parse($data['date_naissance'])->format('Y-m-d');
        $phone = $this->normalizePhone($data['phone']);

        $phone = ltrim($phone, '0');

        $searchPhone = '+243' . $phone;

        $users = DB::table('utilisateurs')
            ->select('id', 'postnom', 'date', 'phone', 'identifiants')
            ->orderBy('id', 'asc')
            ->get();

            $a = "";

        foreach ($users as $user) {
            try {
                $dbPostnom = $this->normalizeText($user->postnom ?? '');

                if ($dbPostnom !== $searchPostnom) {
                    continue;
                }

                $dbDateRaw  = $this->decryptMaybeSerialized($user->date ?? '');
                $dbPhoneRaw = $this->decryptMaybeSerialized($user->phone ?? '');
               

                /*
                |--------------------------------------------------------------------------
                | Nettoyage complet du numéro
                |--------------------------------------------------------------------------
                */
                $dbPhoneRaw = preg_replace('/[^0-9+]/', '', $dbPhoneRaw);

                $dbDate  = Carbon::parse($dbDateRaw)->format('Y-m-d');
                $dbPhone = "+243".$this->normalizePhone($dbPhoneRaw);
                 $a  = $dbPhone;

                if ($dbDate === $searchDate && $dbPhone === $searchPhone) {
                    return response()->json([
                        'found'       => true,
                        'identifiant' => $user->identifiants,
                    ]);
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return response()->json([
            'found'   => false,
            'message' => 'Aucun compte ne correspond à ces informations.',
        ], 404);
    }

    public function recoverPhoneHint(Request $request)
    {
        $data = $request->validate([
            'postnom'       => ['required', 'string', 'max:255'],
            'date_naissance' => ['required', 'date'],
        ]);

        $searchPostnom = $this->normalizeText($data['postnom']);
        $searchDate    = Carbon::parse($data['date_naissance'])->format('Y-m-d');

        $users = DB::table('utilisateurs')
            ->select('id', 'postnom', 'date', 'phone')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($users as $user) {
            try {
                $dbPostnom = $this->normalizeText($user->postnom ?? '');

                if ($dbPostnom !== $searchPostnom) {
                    continue;
                }

                $dbDateRaw = $this->decryptMaybeSerialized($user->date ?? '');
                $dbDate    = Carbon::parse($dbDateRaw)->format('Y-m-d');

                if ($dbDate !== $searchDate) {
                    continue;
                }

                $dbPhoneRaw = $this->decryptMaybeSerialized($user->phone ?? '');
                $maskedPhone = $this->maskPhone($dbPhoneRaw);

                return response()->json([
                    'found'      => true,
                    'phone_hint' => $maskedPhone,
                ]);
            } catch (\Throwable $e) {
                continue;
            }
        }

        return response()->json([
            'found'   => false,
            'message' => 'Aucun numéro correspondant à ces informations.',
        ], 404);
    }

    private function decryptMaybeSerialized(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        try {
            $decrypted = Crypt::decryptString($value);
        } catch (\Throwable $e) {
            $decrypted = $value;
        }

        $maybe = @unserialize($decrypted, ['allowed_classes' => false]);

        if ($maybe !== false || $decrypted === 'b:0;') {
            if (is_string($maybe) || is_numeric($maybe)) {
                return (string) $maybe;
            }

            if (is_array($maybe) || is_object($maybe)) {
                return json_encode($maybe, JSON_UNESCAPED_UNICODE);
            }
        }

        return (string) $decrypted;
    }

    private function normalizeText(?string $value): string
    {
        return Str::of($value ?? '')
            ->ascii()
            ->lower()
            ->squish()
            ->trim()
            ->toString();
    }

    private function normalizePhone(?string $value): string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '243')) {
            $digits = substr($digits, 3);
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return substr($digits, -9);
    }

    private function maskPhone(?string $value): string
    {
        $digits = $this->normalizePhone($value);

        if ($digits === '') {
            return '+243 *** *** ***';
        }

        $part1 = substr($digits, 0, 3);
        $part2 = substr($digits, 3, 3);

        return '+243 ' . $part1 . ' ' . $part2 . ' ***';
    }
}
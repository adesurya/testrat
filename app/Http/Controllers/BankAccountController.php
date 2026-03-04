<?php

namespace App\Http\Controllers;

use App\Supports\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BankAccountController extends Controller
{
    private array $bank_code = [
        ["code" => "567", "name" => "ALLO BANK INDONESIA"],
        ["code" => "040", "name" => "BANGKOK BANK"],
        ["code" => "116", "name" => "BANK ACEH SYARIAH"],
        ["code" => "947", "name" => "BANK ALADIN SYARIAH"],
        ["code" => "531", "name" => "BANK AMAR INDONESIA"],
        ["code" => "061", "name" => "BANK ANZ INDONESIA"],
        ["code" => "037", "name" => "BANK ARTHA GRAHA INTERNASIONAL"],
        ["code" => "137", "name" => "BANK BANTEN"],
        ["code" => "014", "name" => "BANK BCA"],
        ["code" => "536", "name" => "BANK BCA SYARIAH"],
        ["code" => "133", "name" => "BANK BENGKULU"],
        ["code" => "459", "name" => "BANK BISNIS INTERNASIONAL"],
        ["code" => "110", "name" => "BANK BJB"],
        ["code" => "425", "name" => "BANK BJB SYARIAH"],
        ["code" => "009", "name" => "BANK BNI"],
        ["code" => "057", "name" => "BANK BNP PARIBAS INDONESIA"],
        ["code" => "002", "name" => "BANK BRI"],
        ["code" => "451", "name" => "BANK BSI"],
        ["code" => "200", "name" => "BANK BTN"],
        ["code" => "213", "name" => "BANK BTPN"],
        ["code" => "547", "name" => "BANK BTPN SYARIAH"],
        ["code" => "076", "name" => "BANK BUMI ARTA"],
        ["code" => "054", "name" => "BANK CAPITAL INDONESIA"],
        ["code" => "036", "name" => "BANK CCB INDONESIA"],
        ["code" => "022", "name" => "BANK CIMB NIAGA"],
        ["code" => "950", "name" => "BANK COMMONWEALTH"],
        ["code" => "949", "name" => "BANK CTBC INDONESIA"],
        ["code" => "011", "name" => "BANK DANAMON"],
        ["code" => "046", "name" => "BANK DBS INDONESIA"],
        ["code" => "501", "name" => "BANK DIGITAL BCA"],
        ["code" => "111", "name" => "BANK DKI"],
        ["code" => "562", "name" => "BANK FAMA INTERNASIONAL"],
        ["code" => "161", "name" => "BANK GANESHA"],
        ["code" => "087", "name" => "BANK HSBC INDONESIA"],
        ["code" => "945", "name" => "BANK IBK INDONESIA"],
        ["code" => "164", "name" => "BANK ICBC INDONESIA"],
        ["code" => "513", "name" => "BANK INA PERDANA"],
        ["code" => "555", "name" => "BANK INDEX SELINDO"],
        ["code" => "095", "name" => "BANK J TRUST INDONESIA"],
        ["code" => "542", "name" => "BANK JAGO"],
        ["code" => "472", "name" => "BANK JASA JAKARTA"],
        ["code" => "113", "name" => "BANK JATENG"],
        ["code" => "114", "name" => "BANK JATIM"],
        ["code" => "123", "name" => "BANK KALBAR"],
        ["code" => "124", "name" => "BANK KALTIMTARA"],
        ["code" => "441", "name" => "BANK KB BUKOPIN"],
        ["code" => "521", "name" => "BANK KB BUKOPIN SYARIAH"],
        ["code" => "484", "name" => "BANK KEB HANA"],
        ["code" => "121", "name" => "BANK LAMPUNG"],
        ["code" => "131", "name" => "BANK MALUKU MALUT"],
        ["code" => "008", "name" => "BANK MANDIRI"],
        ["code" => "564", "name" => "BANK MANDIRI TASPEN"],
        ["code" => "157", "name" => "BANK MASPION INDONESIA"],
        ["code" => "097", "name" => "BANK MAYAPADA"],
        ["code" => "553", "name" => "BANK MAYORA"],
        ["code" => "426", "name" => "BANK MEGA"],
        ["code" => "506", "name" => "BANK MEGA SYARIAH"],
        ["code" => "151", "name" => "BANK MESTIKA DHARMA"],
        ["code" => "048", "name" => "BANK MIZUHO INDONESIA"],
        ["code" => "485", "name" => "BANK MNC INTERNASIONAL"],
        ["code" => "147", "name" => "BANK MUAMALAT INDONESIA"],
        ["code" => "548", "name" => "BANK MULTIARTA SENTOSA"],
        ["code" => "118", "name" => "BANK NAGARI"],
        ["code" => "503", "name" => "BANK NATIONALNOBU"],
        ["code" => "490", "name" => "BANK NEO COMMERCE"],
        ["code" => "128", "name" => "BANK NTB SYARIAH"],
        ["code" => "130", "name" => "BANK NTT"],
        ["code" => "145", "name" => "BANK NUSANTARA PARAHYANGAN"],
        ["code" => "028", "name" => "BANK OCBC NISP"],
        ["code" => "033", "name" => "BANK OF AMERICA"],
        ["code" => "069", "name" => "BANK OF CHINA (HONG KONG)"],
        ["code" => "146", "name" => "BANK OF INDIA INDONESIA"],
        ["code" => "526", "name" => "BANK OKE INDONESIA"],
        ["code" => "019", "name" => "BANK PANIN"],
        ["code" => "517", "name" => "BANK PANIN DUBAI SYARIAH"],
        ["code" => "132", "name" => "BANK PAPUA"],
        ["code" => "013", "name" => "BANK PERMATA"],
        ["code" => "167", "name" => "BANK QNB INDONESIA"],
        ["code" => "494", "name" => "BANK RAYA INDONESIA"],
        ["code" => "047", "name" => "BANK RESONA PERDANIA"],
        ["code" => "119", "name" => "BANK RIAU KEPRI"],
        ["code" => "523", "name" => "BANK SAHABAT SAMPOERNA"],
        ["code" => "498", "name" => "BANK SBI INDONESIA"],
        ["code" => "152", "name" => "BANK SHINHAN INDONESIA"],
        ["code" => "153", "name" => "BANK SINARMAS"],
        ["code" => "126", "name" => "BANK SULSELBAR"],
        ["code" => "134", "name" => "BANK SULTENG"],
        ["code" => "135", "name" => "BANK SULTRA"],
        ["code" => "127", "name" => "BANK SULUTGO"],
        ["code" => "045", "name" => "BANK SUMITOMO MITSUI INDONESIA"],
        ["code" => "120", "name" => "BANK SUMSEL BABEL"],
        ["code" => "117", "name" => "BANK SUMUT"],
        ["code" => "023", "name" => "BANK UOB INDONESIA"],
        ["code" => "566", "name" => "BANK VICTORIA INTERNATIONAL"],
        ["code" => "405", "name" => "BANK VICTORIA SYARIAH"],
        ["code" => "212", "name" => "BANK WOORI SAUDARA"],
        ["code" => "129", "name" => "BPD BALI"],
        ["code" => "112", "name" => "BPD DIY"],
        ["code" => "115", "name" => "BPD JAMBI"],
        ["code" => "122", "name" => "BPD KALSEL"],
        ["code" => "125", "name" => "BPD KALTENG"],
        ["code" => "688", "name" => "BPR KARYAJATNIKA SADAYA"],
        ["code" => "600", "name" => "BPR SUPRA ARTAPERSADA"],
        ["code" => "031", "name" => "CITIBANK"],
        ["code" => "067", "name" => "DEUTSCHE BANK AG."],
        ["code" => "032", "name" => "JP MORGAN CHASE BANK N.A."],
        ["code" => "016", "name" => "MAYBANK INDONESIA"],
        ["code" => "042", "name" => "MUFG BANK"],
        ["code" => "520", "name" => "PRIMA MASTER BANK"],
        ["code" => "535", "name" => "SEABANK INDONESIA"],
        ["code" => "050", "name" => "STANDARD CHARTERED BANK"]
    ];

    public function bankCode()
    {
        return response()->json([
            'status'    => true,
            'data'      => $this->bank_code
        ]);
    }

    public function bank(Request $request)
    {
        $request->validate([
            'code'      => 'required|numeric|digits:3',
            'account'   => 'required|numeric'
        ]);

        $bankAccount = new BankAccount();

        $result = Cache::remember(
            'bank|'.md5($request->account . $request->code . '|~!SociEye!~'),
            7200,
            fn () => $bankAccount->bank($request->code, $request->account)
        );

        if (!is_null($result))
        {
            if (!session()->has('view_bank|' . md5($request->account . '|~!SociEye!~') ))
            {
                $bank_name = collect($this->bank_code)->where('code', $request->code)->first()['name'] ?? null;

                session()->put('view_bank|' . md5($request->account . '|~!SociEye!~'), 1);
                activity('bank')
                    ->causedBy(auth()->user())
                    ->event('view')
                    ->withProperties([
                        'type'  => 'bank',
                        'data'  => $result
                    ])
                    ->log(':causer.name view BANK ' . '(' . $bank_name . ') Account Number ' . $request->account);
            }

            return response()->json([
                'status'    => true,
                'data'      => $result
            ]);
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }

    public function ewallet(Request $request)
    {
        $request->validate([
            'account'   => 'required|numeric'
        ]);

        $bankAccount = new BankAccount();

        $result = Cache::remember(
            'e-wallet|'.md5($request->account . '|~!SociEye!~'),
            7200,
            fn () => $bankAccount->ewallet($request->account)
        );

        if (!is_null($result))
        {
            if (!session()->has('view_bank|' . md5($request->account . '|~!SociEye!~') ))
            {
                session()->put('view_bank|' . md5($request->account . '|~!SociEye!~'), 1);
                activity('bank')
                    ->causedBy(auth()->user())
                    ->event('view')
                    ->withProperties([
                        'type'  => 'e-wallet',
                        'data'  => $result
                    ])
                    ->log(':causer.name view E-Wallet Account Number ' . $request->account);
            }

            return response()->json([
                'status'    => true,
                'data'      => $result
            ]);
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }
}

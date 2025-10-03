<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Zxing\QrReader;
use Illuminate\Support\Facades\Storage;

class AadhaarController extends Controller
{
    public function showForm()
    {
        return view('auth.register-aadhaar');
    }

    public function parseQrImage(Request $request)
    {
        $request->validate([
            'qr_image' => 'required|image|max:5120'
        ]);

        $path = $request->file('qr_image')->store('aadhaar_qr', 'public');
        $fullPath = storage_path('app/public/' . $path);

        $qrcode = new QrReader($fullPath);
        $rawData = $qrcode->text();

        Storage::disk('public')->delete($path);

        if (!$rawData) {
            return response()->json(['error' => 'QR not readable'], 422);
        }

        // Try decoding Aadhaar QR
        $data = $this->decodeAadhaarData($rawData);

        if (!$data) {
            return response()->json(['error' => 'Invalid or unsupported Aadhaar QR'], 422);
        }

        return response()->json(['data' => $data]);
    }

    protected function decodeAadhaarData($rawData)
    {
        try {
            // Case 1: XML QR (direct XML string)
            if (strpos($rawData, '<') !== false) {
                return $this->parseAadhaarXmlString($rawData);
            }

            // Case 2: Secure QR (Base45 + zlib compressed XML)
            if (class_exists('\Base45\Base45')) {
                $decoded = \Base45\Base45::decode($rawData);
                $xmlText = @gzuncompress($decoded);

                if ($xmlText && strpos($xmlText, '<') !== false) {
                    return $this->parseAadhaarXmlString($xmlText);
                }
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function parseXml(Request $request)
    {
        $request->validate(['xml' => 'required|string']);
        $xml = $request->input('xml');

        $data = $this->parseAadhaarXmlString($xml);
        if (!$data) {
            return response()->json(['error' => 'Invalid Aadhaar data'], 422);
        }

        return response()->json(['data' => $data]);
    }

    protected function parseAadhaarXmlString(string $xmlText)
    {
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xmlText);
        if ($xml === false) {
            return null;
        }

        $attrs = $xml->attributes();
        if (!$attrs) return null;

        $a = [];
        foreach ($attrs as $k => $v) {
            $a[(string)$k] = (string)$v;
        }

        // Split full name into first, middle, last
        $fullName = $a['name'] ?? $a['full_name'] ?? null;
        $parts = $fullName ? explode(" ", $fullName) : [];

        return [
            'First_Name'  => $parts[0] ?? null,
            'Middle_Name' => count($parts) == 3 ? $parts[1] : null,
            'Last_Name'   => count($parts) >= 2 ? $parts[count($parts) - 1] : null,
            'Gender' => $a['gender'] ?? null,
            'Date_of_Birth' => $a['dob'] ?? $a['yob'] ?? null,
            'Mobile_Number' => $a['phone'] ?? null,
            'Whatsapp_Number' => null,
            'Email_ID' => null,
            'Height_(in_cms)' => null,
            'District' => $a['dist'] ?? null,
            'Tehsil' => $a['subdist'] ?? null,
            'Detail_Address_for_Communication' => implode(', ', array_filter([
                $a['house'] ?? null,
                $a['street'] ?? null,
                $a['lm'] ?? null,
                $a['vtc'] ?? null,
                $a['po'] ?? null,
                $a['dist'] ?? null,
                $a['state'] ?? null,
                $a['pc'] ?? null
            ])),
            'Passport' => null,
            'Aadhaar_Details' => $a['uid'] ?? null,
            'Driving_License' => null,
            'Qualification' => null,
            'Graduation/Post_Graduation_Details' => null,
            'Previous_Work_Experience' => null,
            'Total_work_experience' => null,
            'National_Work_experience_details' => null,
            'International_Work_experience_details' => null,
            'Languages_Known' => null,
            'Other_Languages_and_Certifications' => null,
            'Preferred_Job_Role' => null,
            'Additional_Skills' => null,
            'Pincode' => $a['pc'] ?? null,
        ];
    }
}

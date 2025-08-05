<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BeachResource;
use Exception;
use Illuminate\Http\JsonResponse;

class MapController extends Controller {
    /**
     * Retrieve and process the KML file data.
     *
     * @return JsonResponse|BeachResource
     */
    public function showKmlFull() {
        try {
            $filePath = storage_path('app/Mappa_Menorca_Inglese.kml');

            if (!file_exists($filePath)) {
                return Helper::jsonResponse(false, 'KML file not found', 404);
            }

            // Load the KML file and convert it to a SimpleXMLElement object
            $xml = simplexml_load_file($filePath, 'SimpleXMLElement', LIBXML_NOCDATA);

            // Convert the XML object into an associative array
            $kmlArray = json_decode(json_encode($xml), true);

            // Return the processed data as a resource
            return new BeachResource($kmlArray);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while processing the KML file', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}

<?php

namespace App\Http\Resources\Api;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class BeachResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        $data = parent::toArray($request);

        // Process the description field to extract the image URL
        if (isset($data['Document']['Folder'][0]['Placemark'])) {
            foreach ($data['Document']['Folder'][0]['Placemark'] as &$placemark) {
                if (isset($placemark['description'])) {
                    $description = $placemark['description'];

                    // Extract image URL if present
                    preg_match('/<img\s+src="([^"]+)"/i', $description, $matches);
                    $imageUrl = $matches[1] ?? null;

                    // Remove <img> tag from description
                    $cleanDescription = preg_replace('/<img[^>]+>/i', '', $description);

                    // Remove <br><br> occurrences
                    $cleanDescription = str_replace('<br><br>', ' ', $cleanDescription);

                    // Trim whitespace and assign the new values
                    $placemark['image']       = $imageUrl;
                    $placemark['description'] = trim($cleanDescription);
                }

                // If the placemark has a Point and coordinates, process wind direction
                if (isset($placemark['Point']['coordinates'])) {
                    $coordsStr = $placemark['Point']['coordinates'];
                    // Normalize coordinate string by removing extra spaces
                    $coords = explode(',', trim(preg_replace('/\s+/', ' ', $coordsStr)));

                    $latitude  = $coords[0] ?? '';
                    $longitude = $coords[1] ?? '';

                    // Update coordinates to an array with latitude, longitude, and wind_direction
                    $windDirection                     = $this->getWindDirection($latitude, $longitude);
                    $placemark['Point']['coordinates'] = [
                        'latitude'       => $latitude,
                        'longitude'      => $longitude,
                        'wind_direction' => $windDirection,
                    ];
                }
            }
        }

        return $data['Document']['Folder'][0];
    }

    /**
     * Get the wind direction for a given coordinate.
     *
     * @param float|string $latitude
     * @param float|string $longitude
     * @return mixed Wind direction in degrees or null if unavailable.
     */
    private function getWindDirection($latitude, $longitude) {
        // Use your own weather API key and endpoint.
        $apiKey = env('OPENWEATHER_API_KEY'); // Make sure to set this in your .env file.
        $url    = "http://api.openweathermap.org/data/2.5/weather?lat={$latitude}&lon={$longitude}&appid={$apiKey}";

        try {
            $client      = new Client();
            $response    = $client->get($url);
            $weatherData = json_decode($response->getBody(), true);

            if (isset($weatherData['wind']['deg'])) {
                return $weatherData['wind']['deg'];
            }
        } catch (Exception $e) {
            Log::error("Failed to fetch wind direction: " . $e->getMessage());
        }

        return null;
    }
}

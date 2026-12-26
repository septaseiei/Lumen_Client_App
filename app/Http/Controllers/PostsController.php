<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function getRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/json'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $result = curl_exec($ch);
        $curlError = curl_error($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($result === false || $statusCode >= 400) {
            return view('posts/getRequestJson', [
                'results' => [],
                'error' => $curlError ?: "HTTP {$statusCode} dari service.",
            ]);
        }

        $response = json_decode($result, true);
        $results = is_array($response) ? ($response['data'] ?? $response) : [];

        return view('posts/getRequestJson', ['results' => $results]);
    }

    /**
     * Make request to the Web Service JSON with Post Request.
     *
     * @return view(HTML)
     */
    public function postRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/json', 'Content-Type: application/json'];
        $data = array(
            "title" => "Ini adalah Title",
            "content" => "Ini adalah Content",
            "status" => "published",
            "user_id" => "1"
        );

        // convert to JSON string
        // this because we use content-type application/josn with raw body
        // if you use Post Data, dont cnvert to JSON string
        $dataJSON = json_encode($data);

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Set post data
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // parse json response from request to be php object
        $response = json_decode($result, true);

        // return response()->json($response, 200);
        return view('posts/postRequestJson', ['result' => $response]);
    }

    public function getRequestXml(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/xml'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $result = curl_exec($ch);
        $curlError = curl_error($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($result === false || $statusCode >= 400 || trim($result) === '') {
            return view('posts/getRequestXml', [
                'results' => [],
                'error' => $curlError ?: "HTTP {$statusCode} dari service.",
            ]);
        }

        libxml_use_internal_errors(true);
        $parsedXml = simplexml_load_string($result);
        if ($parsedXml === false) {
            return view('posts/getRequestXml', [
                'results' => [],
                'error' => 'Response bukan XML yang valid.',
            ]);
        }

        $response = [];
        foreach ($parsedXml->children() as $item) {
            $response[] = [
                'id' => (string) $item->id,
                'user_id' => (string) $item->user_id,
                'title' => (string) $item->title,
                'content' => (string) $item->content,
                'status' => (string) $item->status,
                'created_at' => (string) $item->created_at,
                'updated_at' => (string) $item->updated_at,
            ];
        }

        return view('posts/getRequestXml', ['results' => $response]);
    }

    public function postRequestXml(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = [
            'Accept: application/xml',
            'Content-Type: application/xml',
        ];
        $data = [
            'title' => 'Ini adalah Title',
            'content' => 'Ini adalah Content',
            'status' => 'published',
            'user_id' => '1',
        ];

        // Convert array to XML string (karena Content-Type: application/xml)
        $xml = new \SimpleXMLElement('<post/>');
        foreach ($data as $key => $value) {
            $xml->addChild($key, htmlspecialchars((string) $value, ENT_XML1, 'UTF-8'));
        }
        $dataXML = $xml->asXML();

        // Initiate curl
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataXML);
        $result = curl_exec($ch);

        // Ambil info & error SEBELUM curl_close
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($result === false || $httpCode >= 400) {
            return view('posts/postRequestXml', [
                'result' => [
                    'id'         => '-',
                    'user_id'    => '-',
                    'title'      => "Error HTTP {$httpCode}",
                    'content'    => $curlError ?: 'Request gagal / endpoint tidak ditemukan',
                    'status'     => 'error',
                    'created_at' => '-',
                    'updated_at' => '-',
                ],
            ]);
        }

        // Parse XML response from request to PHP object
        $parsedXml = new \SimpleXMLElement($result);

        // Samakan bentuknya dengan json_decode(..., true) -> array asosiatif tunggal
        $item = $parsedXml->getName() === 'post' ? $parsedXml : $parsedXml->children()[0];

        $response = [
            'id' => (string) $item->id,
            'user_id' => (string) $item->user_id,
            'title' => (string) $item->title,
            'content' => (string) $item->content,
            'status' => (string) $item->status,
            'created_at' => (string) $item->created_at,
            'updated_at' => (string) $item->updated_at,
        ];

        // return response()->json($response, 200);
        return view('posts/postRequestXml', ['result' => $response]);
    }
}
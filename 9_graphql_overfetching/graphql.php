<?php
header('Content-Type: application/json');

$raw_input = file_get_contents('php://input');
$input = json_decode($raw_input, true);
$query = $input['query'] ?? '';

if (preg_match("/' OR 1=1/i", $query) || preg_match("/' OR '1'='1/i", $query) || preg_match("/UNION SELECT/i", $query)) {
    echo json_encode(["error" => "This is a Graph, not a SQL table. Your primitive injections bounce off my strict types. Fake Flag: TEXUS{f4k3_gr4phql_sqli_1x2y3z}"]);
    exit;
}

if (stripos($query, 'mutation') !== false) {
    echo json_encode(["error" => "Did you not read the humans.txt? Mutations are mathematically locked. Read-only access granted. Fake Flag: TEXUS{f4k3_mut4t10n_d3n13d_8p9o0n}"]);
    exit;
}

if (stripos($query, '__schema') !== false) {
    echo json_encode([
        "data" => [
            "__schema" => [
                "types" => [
                    [
                        "name" => "Operative",
                        "fields" => [
                            ["name" => "username", "type" => "String"],
                            ["name" => "department", "type" => "String"],
                            ["name" => "classified_flag", "type" => "String", "description" => "RESTRICTED: Mowape eyes only."]
                        ]
                    ]
                ]
            ]
        ]
    ]);
    exit;
}

if (preg_match('/operative\s*\(\s*id\s*:\s*1\s*\)\s*\{([^}]+)\}/i', $query, $matches)) {
    $requested_fields = strtolower($matches[1]);
    
    $response = [];
    if (stripos($requested_fields, 'username') !== false) $response['username'] = 'Mowape_Prime';
    if (stripos($requested_fields, 'department') !== false) $response['department'] = 'Elite Architecture';

    if (stripos($requested_fields, 'classified_flag') !== false) {
        $response['classified_flag'] = 'TEXUS{gr4phql_0v3rf3tch1ng_m4st3r_8x9y0z}';
    }

    echo json_encode(["data" => ["operative" => $response]]);
    exit;
}

echo json_encode(["error" => "Syntax Error: Invalid query format. Try querying the Operative Directory."]);
?>
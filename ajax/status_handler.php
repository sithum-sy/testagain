<?php
// Simple PHP script to demonstrate different HTTP status codes
// Get the requested status code from URL parameter

$code = isset($_GET['code']) ? $_GET['code'] : '200';

// Set appropriate headers and return responses based on status code
switch ($code) {
    case '200':
        // 200 OK - Request succeeded
        http_response_code(200);
        echo json_encode([
            'status' => 200,
            'message' => 'Success! The request was completed successfully.',
            'description' => '200 OK - Standard response for successful HTTP requests.'
        ]);
        break;
    
    case '201':
        // 201 Created - Request succeeded and a new resource was created
        http_response_code(201);
        echo json_encode([
            'status' => 201,
            'message' => 'Created! A new resource has been created.',
            'description' => '201 Created - The request has been fulfilled and a new resource created.'
        ]);
        break;
    
    case '400':
        // 400 Bad Request - Server cannot process the request due to client error
        http_response_code(400);
        echo json_encode([
            'status' => 400,
            'message' => 'Bad Request! The server cannot understand the request.',
            'description' => '400 Bad Request - The request contains invalid syntax or parameters.'
        ]);
        break;
    
    case '403':
        // 403 Forbidden - Client doesn't have permission to access the resource
        http_response_code(403);
        echo json_encode([
            'status' => 403,
            'message' => 'Forbidden! You do not have permission to access this resource.',
            'description' => '403 Forbidden - The client does not have access rights to the content.'
        ]);
        break;
    
    case '404':
        // 404 Not Found - Server cannot find the requested resource
        http_response_code(404);
        echo json_encode([
            'status' => 404,
            'message' => 'Not Found! The requested resource does not exist.',
            'description' => '404 Not Found - The server can not find the requested resource.'
        ]);
        break;
    
    case '500':
        // 500 Internal Server Error - Server encountered an unexpected condition
        http_response_code(500);
        echo json_encode([
            'status' => 500,
            'message' => 'Internal Server Error! Something went wrong on the server.',
            'description' => '500 Internal Server Error - The server has encountered a situation it doesn\'t know how to handle.'
        ]);
        break;
    
    default:
        http_response_code(200);
        echo json_encode([
            'status' => 200,
            'message' => 'Unknown status code requested.',
            'description' => 'Please use valid status codes.'
        ]);
}

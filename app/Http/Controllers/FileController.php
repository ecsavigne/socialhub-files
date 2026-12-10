<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function upload(Request $request) {
        try {
            $input = $request->all();
    
            if (!isset($input["file"])) {
                return response("Missing 'file' param", 509);
            }
            if (!isset($input["folder"])) {
                return response("Missing 'folder' param", 509);
            }
    
            if (isset($input['file'])) {
                $file = $input['file'];
    
                $filePath = "/" . $input["folder"];
                if (isset($input["whatsapp"])) {
                    $filePath .= "/" . $input["whatsapp"];
                }
                $filePath .= "/";
    
                $absolutePath = "/var/www/html/public/external_files";
                if (!file_exists($absolutePath.$filePath)) {
                    Log::debug("Path is: $absolutePath" . $filePath);
                    mkdir($absolutePath.$filePath, 0777, true);
                    chmod($absolutePath.$filePath, 0777);
                }
                
                $fileName = $file->getClientOriginalName();
    
                $file->storeAs($filePath, $fileName, 'chats_files');
                $url = env('APP_URL') . "/external_files" . $filePath . $fileName;
                Log::debug("Saved file $url");
    
                return $url;
            }
        } catch (\Throwable $th) {}
    }

    public function uploadShippingFile(Request $request) {
        Log::debug("uploadShippingFile: 1");
        try {
            $input = $request->all();
    
            if (!isset($input["file"])) {
                return response("Missing 'file' param", 509);
            }
            if (!isset($input["template_message_id"])) {
                return response("Missing 'template_message_id' param", 509);
            }
    
            if (isset($input['file'])) {
                $file = $input['file'];
    
                $absolutePath = "/var/www/html/public/external_files/shippingFiles/" . $input["template_message_id"] . "/";
                Log::debug("uploadShippingFile: ", [$absolutePath]);
                if (!file_exists($absolutePath)) {
                    mkdir($absolutePath, 0777, true);
                    chmod($absolutePath, 0777);
                }
                
                $fileName = $file->getClientOriginalName();
                $relativePath = "shippingFiles/" . $input["template_message_id"] . "/";
                Log::debug("uploadShippingFile: ", [$relativePath]);

                $file->storeAs($relativePath, $fileName, 'chats_files');
                $url = env('APP_URL') . "/external_files/" . $relativePath . $fileName;
                Log::debug("Saved file $url");
    
                return $url;
            }
        } catch (\Throwable $th) {
            Log::debug("uploadShippingFile: exception:", [(string)$th]);
            return (string)$th;
        }
    }
}

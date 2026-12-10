<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SystemController extends Controller
{
    public function availableStorage() {
      $a = explode("\n", shell_exec("df -h"))[1];
      Log::debug("availableStorage: ", [$a]);
      $a = str_replace("      ", "\t", $a);
      $a = str_replace("   ", "\t", $a);
      $a = str_replace("  ", "\t", $a);
      $a = explode("\t", $a);
      $availableStorage = str_replace("G", "", $a[4]);
      // Log::debug("availableStorage: ", [$availableStorage]);
      return $availableStorage;
    }
}

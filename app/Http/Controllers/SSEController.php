<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Cache;

class SSEController extends Controller
{
    /**
     * Stream SSE events.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function stream(Request $request)
    {
        // Disable output buffering for Nginx/Apache to ensure events are sent immediately
        if (function_exists('apache_setenv')) {
            @apache_setenv('no-gzip', 1);
        }
        ini_set('output_buffering', 'off');
        ini_set('zlib.output_compression', false);

        $response = new StreamedResponse(function () use ($request) {
            // CRITICAL: Close session immediately to prevent locking other requests
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }

            $startTime = time();
            // Worker Rotation: Close connection after 60 seconds to release PHP-FPM worker
            // The frontend (EventSource) will automatically reconnect.
            $maxExecutionTime = 60;

            while (true) {
                if (connection_aborted()) {
                    break;
                }

                // Force client to reconnect to allow worker rotation
                if ((time() - $startTime) > $maxExecutionTime) {
                    break;
                }

                $event = Cache::pull('sse_queue');

                if ($event) {
                    echo "event: message\n";
                    echo 'data: ' . json_encode($event) . "\n\n";

                    if (ob_get_level() > 0) {
                        ob_flush();
                    }
                    flush();
                }

                // Heartbeat to keep connection alive and prevent intermediate proxies from timeout
                // Also helps detect client disconnection (connection_aborted)
                echo ": heartbeat\n\n";
                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();

                // Sleep is MANDATORY to prevent 100% CPU usage
                sleep(1);
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no'); // Nginx: unbuffered

        return $response;
    }

    public function getData(Request $request)
    {
        $data = 'Hello this is test response';
        // $data = Cache::get('sse_queue', []);
        return response()->json($data);
    }
}

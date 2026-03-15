<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class QueryLogMiddleware
{
    /**
     * リクエスト中に実行された SQL を収集し、
     * storage/logs/sql.log へ出力する。
     */
    public function handle(Request $request, Closure $next): Response
    {
        $queries = [];

        DB::listen(function (QueryExecuted $query) use (&$queries): void {
            $queries[] = [
                'sql' => $query->sql,
                'bindings' => $query->bindings,
                'time_ms' => $query->time,
                'raw_sql' => method_exists($query, 'toRawSql') ? $query->toRawSql() : $query->sql,
            ];
        });

        $startedAt = microtime(true);

        $response = $next($request);

        $requestTimeMs = round((microtime(true) - $startedAt) * 1000, 2);
        $queryCount = count($queries);
        $totalQueryTimeMs = round(collect($queries)->sum('time_ms'), 2);

        Log::channel('sql')->info('query_log', [
            'path' => $request->path(),
            'method' => $request->method(),
            'query_count' => $queryCount,
            'total_query_time_ms' => $totalQueryTimeMs,
            'request_time_ms' => $requestTimeMs,
            'queries' => $queries,
        ]);

        $response->headers->set('X-Query-Count', (string) $queryCount);
        $response->headers->set('X-Total-Query-Time-Ms', (string) $totalQueryTimeMs);

        return $response;
    }
}

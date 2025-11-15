<?php

/**
 * Cache Helper untuk optimasi performa
 * Mengurangi query database dengan caching
 */

if (!function_exists('cache_remember')) {
    /**
     * Cache data dengan key tertentu
     * 
     * @param string $key Cache key
     * @param int $ttl Time to live dalam detik
     * @param callable $callback Fungsi untuk get data jika cache tidak ada
     * @return mixed
     */
    function cache_remember($key, $ttl, $callback)
    {
        $cache = \Config\Services::cache();
        
        $data = $cache->get($key);
        
        if ($data === null) {
            $data = $callback();
            $cache->save($key, $data, $ttl);
        }
        
        return $data;
    }
}

if (!function_exists('cache_forget')) {
    /**
     * Hapus cache dengan key tertentu
     * 
     * @param string $key Cache key
     * @return bool
     */
    function cache_forget($key)
    {
        $cache = \Config\Services::cache();
        return $cache->delete($key);
    }
}

if (!function_exists('cache_flush')) {
    /**
     * Hapus semua cache
     * 
     * @return bool
     */
    function cache_flush()
    {
        $cache = \Config\Services::cache();
        return $cache->clean();
    }
}


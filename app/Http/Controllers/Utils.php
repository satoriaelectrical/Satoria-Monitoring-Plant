<?php

/**
 * Class Utils
 */

namespace App\Http\Controllers;

use /**
 * Base class for Faker providers.
 */
    Faker\Provider\Base;
use Illuminate\Support\Facades\Log;
use /**
 * Class for interacting with JSON data
 *
 * @package Psy\Util
 */
    Psy\Util\Json;
use /**
 * Retrieves all files and directories within a given directory recursively.
 *
 * @param string $directory The starting directory.
 *
 * @return array The list of files and directories.
 */
    RecursiveDirectoryIterator;
use /**
 * Retrieve an instance of RecursiveIteratorIterator
 *
 * @param RecursiveIterator $iterator The recursive iterator
 * @param int $mode The mode of iteration (default = RecursiveIteratorIterator::SELF_FIRST)
 * @param int $flags The flags applied to the iterator (default = RecursiveIteratorIterator::CATCH_GET_CHILD)
 * @return RecursiveIteratorIterator
 */
    RecursiveIteratorIterator;

/**
 * Class Utils
 */
class Utils
{
    /**
     * Remove special characters from a string and convert it to lowercase.
     *
     * @param string $char The string to be processed. Default is an empty string.
     * @return string The modified string with special characters removed and converted to lowercase.
     */
    public static function lName($char=''){
        return strtolower(preg_replace('/[^A-Za-z0-9]/', '', $char));
    }

    /**
     * Retrieve the value of an item in the array based on the given string tag.
     *
     * @param array $array The array to search through.
     * @param string $string The string tag to match against.
     * @return mixed|null The value of the matched item, or null if no match found.
     */
    public static function getTagsValues($array, $string)
    {
        foreach ($array as $item) {
            if($item['tags'] == $string) {
                return $item['value'];
            }
        }
    }

    /**
     * Generates a unique table name for a given line and device.
     *
     * @param string $line The line name.
     * @param string $device The device name.
     * @return string The unique table name consisting of the line name, underscore, and the machine name.
     */
    public static function getTableName($line, $device)
    {
        $device = self::machine($device);
        $line = self::lName($line);
        return $line . '_' . $device;
    }

    /**
     * Generates a unique machine name for a given device.
     *
     * @param string $device The device name.
     * @return string The unique machine name prefixed with "MCH".
     */
    public static function machine($device)
    {
        return "MCH".Utils::lName($device);
    }

    /**
     * Encode an associative array into a JSON string.
     *
     * @param array $array The associative array to encode.
     * @return string|null The JSON encoded string or null if the encoding failed.
     */
    public static function arrayToFun($array)
    {
        return json_encode($array);
    }

    /**
     * Decode a base64 encoded string into an associative array.
     *
     * @param string $base64 The base64 encoded string to decode.
     * @return array|null  The decoded associative array.
     */
    public static function funToArray($base64)
    {
        return (array) json_decode($base64);
    }

    /**
     * Transform an array of sensor data into a formatted output array.
     *
     * This method takes an array of sensor data and transforms it into a formatted output array.
     * The sensor data should have an 'id' key that contains a string in the format 'channel.device.tag'.
     * Only sensor data with a valid three-part id will be transformed.
     *
     * @param array $dataSensor The array of sensor data to transform.
     * @param string $line The line name.
     * @return array The transformed output array.
     */
    public static function transformArray($dataSensor, $line = ''):array
    {
        $informationData = explode(".",$dataSensor[0]['id']);
        $channelData = $informationData[0];
        $deviceData = $informationData[1];
        $dataOutput = [];

        foreach ($dataSensor as $sensor) {
            // Split the id into parts
            $ids = explode('.', $sensor['id']);
            if (count($ids) === 3) {
                $channel = $ids[0];
                $device = $ids[1];
                $tag = $ids[2];

                if (empty($dataOutput[self::getTableName($line,$device)]['channel'])) {
                    $dataOutput[self::getTableName($line,$device)]['channel'] = $channel;;
                }

                if (empty($dataOutput[self::getTableName($line,$device)]['device'])) {
                    $dataOutput[self::getTableName($line,$device)]['device'] = $device;;
                }

                if (empty($dataOutput[self::getTableName($line,$device)]['tableName'])) {
                    $dataOutput[self::getTableName($line,$device)]['tableName'] = self::getTableName($line,$device);
                }

                if (empty($dataOutput[self::getTableName($line,$device)][self::lName($tag)])) {
                    $dataOutput[self::getTableName($line,$device)][self::lName($tag)] = $sensor['v'];
                }
            }
        }

        return $dataOutput;
    }

    /**
     * Delete a directory and its contents.
     *
     * This method deletes a directory and all its contents, including subdirectories and files.
     * If the specified path does not exist, the method will exit early.
     *
     * @param string $path The path of the directory to delete.
     * @return void
     */
    public static function deleteDirectory($path): void
    {
        if (!file_exists($path)) {
            Log::error('folder doesnt exist: ' . $path);
            return;
        }

        if (is_dir($path)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );

            foreach ($files as $fileinfo) {
                $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                $todo($fileinfo->getRealPath());
            }

            rmdir($path);
        } else {
            unlink($path);
        }
    }

    /**
     * Check if the application is running in a fresh state.
     *
     * This method checks if the application is running in a fresh state by
     * verifying if it is running in the console and if the '--fresh' option
     * is present in the command line arguments.
     *
     * @return bool True if the application is running in a fresh state, false otherwise.
     */
    public static function isFresh(): bool
    {
        // Get the command line arguments
        $args = $_SERVER['argv'] ?? [];
        return app()->runningInConsole() && app()->runningInConsole() && in_array('--fresh', $args);
    }
}

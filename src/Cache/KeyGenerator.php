<?php

namespace Timber\Cache;

class KeyGenerator
{
    /**
     * @return string
     */
    public function generateKey(mixed $value)
    {
        if ($value instanceof TimberKeyGeneratorInterface) {
            return $value->_get_cache_key();
        }

        if (\is_array($value) && isset($value['_cache_key'])) {
            return $value['_cache_key'];
        }

        $key = \md5(\json_encode($value));
        if (\is_object($value)) {
            $key = $value::class . ';' . $key;
        }

        // Replace any of the reserved characters.
        $key = \preg_replace('/[{}()\/\\\@:]/', ';', $key);

        return $key;
    }
}

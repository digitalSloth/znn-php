<?php

namespace DigitalSloth\ZnnPhp\Abi;

use DigitalSloth\ZnnPhp\Abi\Types\Address;
use DigitalSloth\ZnnPhp\Abi\Types\Boolean;
use DigitalSloth\ZnnPhp\Abi\Types\Bytes;
use DigitalSloth\ZnnPhp\Abi\Types\DynamicArray;
use DigitalSloth\ZnnPhp\Abi\Types\DynamicBytes;
use DigitalSloth\ZnnPhp\Abi\Types\Hash;
use DigitalSloth\ZnnPhp\Abi\Types\Integer;
use DigitalSloth\ZnnPhp\Abi\Types\SizedArray;
use DigitalSloth\ZnnPhp\Abi\Types\Str;
use DigitalSloth\ZnnPhp\Abi\Types\TokenStandard;
use DigitalSloth\ZnnPhp\Abi\Types\Tuple;
use DigitalSloth\ZnnPhp\Abi\Types\Uinteger;
use DigitalSloth\ZnnPhp\Exceptions\DecodeException;
use DigitalSloth\ZnnPhp\Exceptions\EncodeException;
use DigitalSloth\ZnnPhp\Utilities;

class Abi
{
    protected array $abi = [];

    protected Handler $handler;

    public function __construct(?string $abi = null)
    {
        if ($abi) {
            $this->abi = json_decode($abi, true, 512, JSON_THROW_ON_ERROR);
        }

        $this->handler = new Handler([
            'address' => new Address,
            'bool' => new Boolean,
            'bytes' => new Bytes,
            'dynamicBytes' => new DynamicBytes,
            'hash' => new Hash,
            'int' => new Integer,
            'string' => new Str,
            'tokenStandard' => new TokenStandard,
            'uint' => new Uinteger,
            'sizedArray' => new SizedArray,
            'dynamicArray' => new DynamicArray,
            'tuple' => new Tuple,
        ]);
    }

    public function getMethods(): array
    {
        $methods = [];

        foreach ($this->abi as $abi) {
            if ($abi['type'] === 'function') {
                $methods[] = $abi['name'];
            }
        }

        return $methods;
    }

    public function getMethodSignature($methodName): string
    {
        if ($this->checkMethodName($methodName)) {
            $inputs = $this->getParameterTypes($methodName);
            return mb_convert_encoding("{$methodName}($inputs)", 'UTF-8');
        }

        return mb_convert_encoding("{$methodName}()", 'UTF-8');
    }

    public function getMethodFingerprint($methodName): string
    {
        $signature = $this->getMethodSignature($methodName);
        $hash = Utilities::sha3($signature);

        return substr($hash, 0, 8);
    }

    public function stripSignatureFingerprint($data): string
    {
        return substr(Utilities::toHex($data), 8);
    }

    public function getParameterTypes($methodName): string
    {
        $inputs = [];

        foreach ($this->abi as $abi) {
            if ($abi['name'] === $methodName) {
                foreach ($abi['inputs'] as $input) {
                    $inputs[] = $input['type'];
                }

                break;
            }
        }

        return implode(',', $inputs);
    }

    public function getParameterNames($methodName): string
    {
        $inputs = [];

        foreach ($this->abi as $abi) {
            if ($abi['name'] === $methodName) {
                foreach ($abi['inputs'] as $input) {
                    $inputs[] = $input['name'];
                }

                break;
            }
        }

        return implode(',', $inputs);
    }

    public function decode($methodName, $data): ?array
    {
        $data = $this->stripFingerprint($data);
        $types = $this->getParameterTypes($methodName);
        $types = explode(',', $types);

        if (! empty($data)) {
            try {
                return $this->handler->decodeParameters($types, $data);
            } catch (\Exception $ex) {
                throw new DecodeException($ex);
            }
        }

        return null;
    }

    public function encode($methodName, $data): ?string
    {
        $signature = $this->getMethodFingerprint($methodName);
        $types = $this->getParameterTypes($methodName);
        $types = explode(',', $types);

        if (! empty($data)) {
            try {
                $output = $this->handler->encodeParameters($types, $data);
                $output = $signature . Utilities::stripZero($output);
                return Utilities::hexToBin($output);
            } catch (\Exception $ex) {
                throw new EncodeException($ex);
            }
        }

        if ($this->checkMethodName($methodName) && $this->getParameterTypes($methodName) === '') {
            return Utilities::hexToBin($signature);
        }

        return null;
    }

    private function checkMethodName($methodName): string
    {
        foreach ($this->abi as $abi) {
            if ($abi['name'] === $methodName) {
                return true;
            }
        }

        return false;
    }

    private function stripFingerprint($data): string
    {
        return substr(Utilities::toHex($data), 8);
    }
}

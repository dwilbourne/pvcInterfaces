<?php

namespace pvc\interfaces\err;

interface XCodeInterface
{
    /**
     * returns a text string describing the code
     */
    public function code(): string;

    /**
     * Returns a template like "Gateway {gateway:%s} timed out after {ms:%d} ms (fee: {fee:%.2f}).
     */
    public function messageTemplate(): string;

    /**
     * returns an int obtained from the Packages enum (located in pvcErr) corresponding to the package of the class that implements
     * this interface.
     */
    public function package(): int;

    /**
     * returns an int obtained from the Severities enum (located in pvcErr) corresponding to the severity of the error.
     */
    public function severity(): int;

    /**
     * returns an int obtained from the ErrorCategory enum (located in pvcErr) corresponding to the type of exception.
     */
    public function errorCategory(): int;

    /**
     * returns an int obtained from the RetryPolicies enum (located in pvcErr) corresponding to the retry policy.
     */
    public function retryPolicy(): int;
}

<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 * @copyright 2009-2022 Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Git\Schema;

use Garden\Git\Exception\GitException;
use Garden\Schema\Schema;
use Garden\Schema\ValidationException;

/**
 * Schema that throws GitExceptions instead of ValidationExceptions.
 */
final class GitSchema extends Schema {

    /**
     * Overridden to throw the correct type of exception.
     *
     * @inheritDoc
     * @throws GitException
     */
    #[\Override]
    public function validate($data, $options = []) {
        try {
            return parent::validate($data, $options);
        } catch (ValidationException $exception) {
            throw new GitException($exception->getMessage(), 422, $exception);
        }
    }
}

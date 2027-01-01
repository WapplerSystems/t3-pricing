<?php

declare(strict_types=1);

namespace WapplerSystems\Pricing\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/**
 * A feature group, e.g. "Usage" or "Card fees".
 *
 * inCard and inMatrix decide separately where the group appears: some groups
 * belong on the card, others in the comparison table only.
 */
class Group extends AbstractEntity
{
    protected string $title = '';

    /** 'list' = checklist, 'pairs' = label/value pairs */
    protected string $layout = 'list';
    protected bool $inCard = true;
    protected bool $inMatrix = true;

    /** @var ObjectStorage<Attribute> */
    protected ObjectStorage $attributes;

    public function __construct()
    {
        $this->initializeObject();
    }

    /**
     * Extbase calls this instead of the constructor when it reconstitutes a record.
     */
    public function initializeObject(): void
    {
        $this->attributes = new ObjectStorage();
    }

    public function getTitle(): string { return $this->title; }
    public function getLayout(): string { return $this->layout; }
    public function isInCard(): bool { return $this->inCard; }
    public function isInMatrix(): bool { return $this->inMatrix; }

    /** @return ObjectStorage<Attribute> */
    public function getAttributes(): ObjectStorage { return $this->attributes; }
}

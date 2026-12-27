<?php

/**
 * SPDX-FileCopyrightText: 2026 Maho <https://mahocommerce.com>
 * SPDX-License-Identifier: OSL-3.0
 */

declare(strict_types=1);

use Maho\Data\Tree;
use Maho\Data\Tree\Node;

describe('Tree::getPath()', function (): void {
    beforeEach(function (): void {
        $this->tree = new Tree();
        $root = $this->tree->addNode(new Node(['id' => 1], 'id', $this->tree));
        $this->parent = $this->tree->appendChild(['id' => 2], $root);
        $this->child = $this->tree->appendChild(['id' => 3], $this->parent);
    });

    it('returns the path of a node', function (): void {
        expect($this->tree->getPath($this->child))->toBe([$this->child, $this->parent]);
    });

    it('returns the same path for the id of the node', function (): void {
        expect($this->tree->getPath(3))->toBe([$this->child, $this->parent]);
    });

    it('returns an empty path for an unknown id', function (): void {
        expect($this->tree->getPath(99))->toBe([]);
    });
});

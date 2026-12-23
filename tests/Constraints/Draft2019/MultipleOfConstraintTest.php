<?php

declare(strict_types=1);

namespace JsonSchema\Tests\Constraints\Draft2019;

use JsonSchema\Constraints\Drafts\Draft2019\MultipleOfConstraint;
use JsonSchema\Tests\Constraints\VeryBaseTestCase;

class MultipleOfConstraintTest extends VeryBaseTestCase
{
    /**
     * @dataProvider provideNonPositiveMultipleOf
     *
     * @param int|float $multipleOf
     */
    public function testANonPositiveMultipleOfIsIgnored($multipleOf): void
    {
        $constraint = new MultipleOfConstraint();
        $schema = (object) ['multipleOf' => $multipleOf];
        $value = 5;

        $constraint->check($value, $schema);

        $this->assertSame([], $constraint->getErrors());
    }

    /**
     * @return array<string, array{int|float}>
     */
    public static function provideNonPositiveMultipleOf(): array
    {
        return [
            'zero' => [0],
            'zero as float' => [0.0],
            'negative integer' => [-2],
        ];
    }

    public function testAValueThatIsNotAMultipleIsReported(): void
    {
        $constraint = new MultipleOfConstraint();
        $schema = (object) ['multipleOf' => 2];
        $value = 5;

        $constraint->check($value, $schema);

        $this->assertCount(1, $constraint->getErrors());
    }

    /**
     * @dataProvider provideLargeMultiples
     *
     * @param int|float $value
     */
    public function testALargeMultipleOfAFractionIsValid($value, float $multipleOf): void
    {
        $constraint = new MultipleOfConstraint();
        $schema = (object) ['multipleOf' => $multipleOf];

        $constraint->check($value, $schema);

        $this->assertSame([], $constraint->getErrors());
    }

    /**
     * @return array<string, array{int|float, float}>
     */
    public static function provideLargeMultiples(): array
    {
        return [
            'two decimals' => [1234567.89, 0.01],
            'two decimals, negative' => [-1234567.89, 0.01],
            'one decimal' => [679445.1, 0.1],
            'three decimals' => [5135491.918, 0.001],
        ];
    }

    /**
     * @dataProvider provideLargeValuesThatAreNotAMultiple
     *
     * @param int|float $value
     * @param int|float $multipleOf
     */
    public function testALargeValueThatIsNotAMultipleIsReported($value, $multipleOf): void
    {
        $constraint = new MultipleOfConstraint();
        $schema = (object) ['multipleOf' => $multipleOf];

        $constraint->check($value, $schema);

        $this->assertCount(1, $constraint->getErrors());
    }

    /**
     * @return array<string, array{int|float, int|float}>
     */
    public static function provideLargeValuesThatAreNotAMultiple(): array
    {
        return [
            'one decimal too many' => [1234567.891, 0.01],
            'a millionth off' => [1234567.890001, 0.01],
            'odd number and an integer' => [9007199254740991.0, 2],
            'odd number and an integer as float' => [9007199254740991.0, 2.0],
        ];
    }
}

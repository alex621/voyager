<?php

namespace TCG\Voyager\Tests\Unit;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use TCG\Voyager\Support\UploadName;
use TCG\Voyager\Tests\TestCase;

class UploadNameTest extends TestCase
{
    public function testPublicUploadNames(): void
    {
        UploadName::validate(UploadedFile::fake()->image('picture.JPG'), true);
        UploadName::validate(UploadedFile::fake()->create('report.pdf'));
        foreach (['file.PHP', '.hidden.jpg', 'file.php.png', 'name.html', 'no-extension'] as $name) {
            try {
                UploadName::validate(UploadedFile::fake()->create($name));
                $this->fail('Unsafe upload name accepted');
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('file', $exception->errors());
            }
        }
    }
}

<?php

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Services\OtpService;
use Tests\TestCase;

class OtpMailTest extends TestCase
{
    public function test_the_subject_contains_the_app_name(): void
    {
        $mail = new OtpMail('123456');

        $mail->assertHasSubject('Your '.config('app.name').' password reset code');
    }

    public function test_the_email_shows_the_code_and_the_expiry(): void
    {
        $mail = new OtpMail('048213');

        $mail->assertSeeInText('048213');
        $mail->assertSeeInText('expires in '.OtpService::EXPIRY_MINUTES.' minutes');
    }

    public function test_the_email_is_plain_text_only(): void
    {
        $content = (new OtpMail('123456'))->content();

        $this->assertSame('mail.otp', $content->text);
        $this->assertNull($content->view);
        $this->assertNull($content->html);
    }
}

<?php

namespace App\Http\Controllers;

use App\Mail\QuotationRequestMail;
use App\Models\ContactEnquiry;
use App\Models\Service;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    /**
     * The services a visitor can choose in the quotation form: the names of the services the website shows.
     *
     * @return list<string>
     */
    public static function serviceOptions(): array
    {
        return Service::forWebsite()->pluck('title')->all();
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(?:(?:\+|00)91(?:\s|\.|-)?)?0?[6-9](?:(?:\s|\.|-)*\d){9}$/'],
            'email' => ['nullable', 'email:rfc', 'max:254'],
            'company' => ['nullable', 'string', 'max:160'],
            'service' => ['nullable', Rule::in(self::serviceOptions())],
            'details' => ['nullable', 'string', 'max:10000'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);

        ContactEnquiry::create($validated);

        $mailer = config('mail.default');
        $fallbackMailers = (array) config('mail.mailers.failover.mailers', []);
        $notificationWarning = null;

        if (
            in_array($mailer, ['log', 'array'], true)
            || ($mailer === 'failover' && in_array('log', $fallbackMailers, true))
        ) {
            $notificationWarning = 'Your enquiry was saved, but email notifications are not configured.';
        } else {
            try {
                $message = new QuotationRequestMail($validated);

                if (! empty($validated['email'])) {
                    $message->replyTo($validated['email'], $validated['name']);
                }

                Mail::to('atyushalogistics@gmail.com')->send($message);
            } catch (TransportExceptionInterface|InvalidArgumentException $exception) {
                report($exception);
                $notificationWarning = 'Your enquiry was saved, but we could not send the notification email.';
            }
        }

        $response = redirect()->to(route('home').'#contact')
            ->with('success', SiteContent::text('quote.success_message'));

        if ($notificationWarning !== null) {
            $response->with('warning', $notificationWarning);
        }

        return $response;
    }
}

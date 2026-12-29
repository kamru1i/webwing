<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>New Inquiry — {{ $contactMessage->reference_code }}</title>
  </head>
  <body style="font-family: Arial, sans-serif; color: #19191a; line-height: 1.6; max-width: 640px; margin: 0 auto; padding: 24px;">
    <h2 style="margin-bottom: 8px;">New Project Inquiry</h2>
    <p style="color: #52525b; margin-top: 0;">Reference: <strong>{{ $contactMessage->reference_code }}</strong></p>

    <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
      <tr>
        <td style="padding: 8px 0; font-weight: bold; width: 150px;">Name</td>
        <td style="padding: 8px 0;">{{ $contactMessage->name }}</td>
      </tr>
      <tr>
        <td style="padding: 8px 0; font-weight: bold;">Email</td>
        <td style="padding: 8px 0;"><a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a></td>
      </tr>
      @if ($contactMessage->phone)
        <tr>
          <td style="padding: 8px 0; font-weight: bold;">Phone</td>
          <td style="padding: 8px 0;">{{ $contactMessage->phone }}</td>
        </tr>
      @endif
      @if ($contactMessage->company)
        <tr>
          <td style="padding: 8px 0; font-weight: bold;">Company</td>
          <td style="padding: 8px 0;">{{ $contactMessage->company }}</td>
        </tr>
      @endif
      @if ($contactMessage->service_interest)
        <tr>
          <td style="padding: 8px 0; font-weight: bold;">Service</td>
          <td style="padding: 8px 0;">{{ $contactMessage->service_interest }}</td>
        </tr>
      @endif
      @if ($contactMessage->budget)
        <tr>
          <td style="padding: 8px 0; font-weight: bold;">Estimated Budget</td>
          <td style="padding: 8px 0;">{{ $contactMessage->budget }}</td>
        </tr>
      @endif
    </table>

    <div style="padding: 16px; background: #f4f4f5; border-radius: 8px;">
      <p style="margin: 0 0 8px; font-weight: bold;">Message</p>
      <p style="margin: 0; white-space: pre-line;">{{ $contactMessage->message }}</p>
    </div>

    <p style="font-size: 12px; color: #71717a; margin-top: 24px;">
      Sent from {{ config('webwing.name') }} web inquiry form.
    </p>
  </body>
</html>

public function handle(): void
{
    $email = new SendEmail($this->data);
    Mail::to($this->data['email'])->send($email);
}

<x-layout>
    <form action="/register" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">Register</legend>

            <label class="label" for="name">Name</label>
            <input type="text" name="name" class="input" placeholder="Your Name" required />
            <x-forms.error name="name" />

            <label class="label" for="email">Email</label>
            <input type="email" name="email" class="input" placeholder="Your Email" required />
            <x-forms.error name="email" />

            <label class="label" for="password">Password</label>
            <input type="password" name="password" class="input" placeholder="Password" required />
            <x-forms.error name="password" />

            <label class="label" for="password_confirmation">Password Confirmation</label>
            <input type="password" name="password_confirmation" class="input" placeholder="Confirm Password"
                required />

            <button class="btn btn-neutral mt-4" data-test="register-button">Register</button>
        </fieldset>
    </form>
</x-layout>

<x-layout>
    <form method="POST" action="/ideas">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">New Idea</legend>

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Description</legend>
                <textarea class="textarea h-24" name="description" placeholder="Your Idea"></textarea>

                <x-forms.error name="description" />
            </fieldset>

            <button class="btn btn-neutral mt-4">Create</button>
        </fieldset>
    </form>
</x-layout>

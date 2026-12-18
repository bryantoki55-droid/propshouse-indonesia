<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'projects' => array_slice(config('propshouse.projects'), 0, 4),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'about' => config('propshouse.about'),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'capabilities' => config('propshouse.capabilities'),
            'comparison' => config('propshouse.service_comparison'),
        ]);
    }

    public function projects(): View
    {
        return view('pages.projects', [
            'projects' => config('propshouse.projects'),
        ]);
    }

    public function project(string $project): View
    {
        $projects = collect(config('propshouse.projects'));
        $item = $projects->firstWhere('slug', $project);

        abort_if($item === null, 404);

        $index = $projects->search(fn (array $candidate) => $candidate['slug'] === $project);

        return view('pages.project-show', [
            'project' => $item,
            'nextProject' => $projects->get(($index + 1) % $projects->count()),
        ]);
    }

    public function organization(): View
    {
        return view('pages.organization', [
            'organization' => config('propshouse.organization'),
        ]);
    }

    public function contact(Request $request): View
    {
        $inquiryTypes = config('propshouse.inquiry_types');
        $requested = $request->query('service', 'general');
        $requested = is_string($requested) ? $requested : 'general';

        return view('pages.contact', [
            'inquiryTypes' => $inquiryTypes,
            'selectedInquiry' => array_key_exists($requested, $inquiryTypes) ? $requested : 'general',
        ]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'inquiry_type' => ['required', Rule::in(array_keys(config('propshouse.inquiry_types')))],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        /*
         * Company-profile scope: validate the inquiry structure and return a
         * clear status. Email delivery / CRM hand-off is not connected yet.
         */
        $status = config('propshouse.contact.status_message');

        return redirect()
            ->to(route('contact').'#contact-form')
            ->with('status', $status)
            ->withInput($request->only('name', 'email', 'phone', 'inquiry_type'));
    }
}

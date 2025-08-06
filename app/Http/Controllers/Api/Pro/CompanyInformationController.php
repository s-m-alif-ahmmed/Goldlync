<?php

namespace App\Http\Controllers\Api\Pro;

use Exception;
use App\Helpers\Helper;
use App\Models\Attribute;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\CompanyInformation;
use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use App\Models\CompanyFaq;
use App\Models\Language;
use App\Models\License;
use App\Models\Service;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProSignUpMail;

class CompanyInformationController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $data = CompanyInformation::with('user')->where('user_id', auth()->id())->first();

        if (!$data) {
            return $this->error('Company Information Not Found', [], 404);
        }
        $data->pro_status = $data->user->pro_status; 
        $attributes = Attribute::where('company_information_id', $data->id)->get();
        $service_types = Service::where('company_information_id', $data->id)->get();
        $license = License::where('company_information_id', $data->id)->get();
        $language = Language::where('company_information_id', $data->id)->get();
        $business_hours = BusinessHour::where('company_information_id', $data->id)->get();
        $faqs = CompanyFaq::where('company_information_id', $data->id)->get();
        return $this->success('Company Information Fetched Successfully', [
            'company_information' => $data,
            'attributes' => $attributes,
            'service_type' => $service_types,
            'license' => $license,
            'language' => $language,
            'business_hours' => $business_hours,
            'faqs' => $faqs,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'nullable|string',
                'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
                'details' => 'nullable|string',
                'business_duration' => 'nullable|string',
                'team_members' => 'nullable|string',
                'competitive_advantages' => 'nullable|string',
                'customer_hiring_factors' => 'nullable|array',
                'customer_hiring_factors.*' => 'nullable|string',
                'service_type' => 'nullable|array',
                'service_type.*' => 'nullable|string',
                'license_number' => 'nullable|array',
                'work_area' => 'nullable|string',
                'service_radius' => 'nullable|string',
                'location' => 'nullable|string',
                'longitude' => 'nullable|string',
                'latitude' => 'nullable|string',
                'budget_preferences' => 'nullable|string',
                'referral_sources' => 'nullable|string',
                'language' => 'nullable|array',
                'language.*' => 'nullable|string',
                'warranty' => 'nullable|in:Yes,No',
                'insurance_number' => 'nullable|string',
                'payment_method' => 'nullable|array',
                'email' => 'nullable|string|email|unique:company_information,email',
            ]);

            $logo = null;
            if ($request->hasFile('logo')) {
                $imagePath = Helper::fileUpload(
                    $request->file('logo'),
                    'company',
                    time() . '_' . $request->file('logo')->getClientOriginalName()
                );
                $logo = $imagePath;
            }

            $companyInformation = CompanyInformation::create([
                'user_id' => auth()->id(),
                'name' => $request->name,
                'logo' => $logo,
                'details' => $request->details,
                'business_duration' => $request->business_duration,
                'team_members' => $request->team_members,
                'competitive_advantages' => $request->competitive_advantages,
                'license_number' => $request->license_number,
                'work_area' => $request->work_area,
                'service_radius' => $request->service_radius,
                'location' => $request->location,
                'longitude' => $request->longitude,
                'latitude' => $request->latitude,
                'budget_preferences' => $request->budget_preferences,
                'referral_sources' => $request->referral_sources,
                'warranty' => $request->warranty,
                'insurance_number' => $request->insurance_number,
            ]);

            $attributes = [];
            foreach ($request->customer_hiring_factors ?? [] as $factor) {
                $attributes[] = Attribute::create([
                    'company_information_id' => $companyInformation->id,
                    'name' => $factor,
                    'status' => 'Active',
                ]);
            }

            $services = [];
            foreach ($request->service_type ?? [] as $service) {
                $services[] = Service::create([
                    'company_information_id' => $companyInformation->id,
                    'name' => $service,
                    'status' => 'Active',
                ]);
            }

            $languages = [];
            foreach ($request->language ?? [] as $language) {
                $languages[] = Language::create([
                    'company_information_id' => $companyInformation->id,
                    'name' => $language,
                    'status' => 'Active',
                ]);
            }

            $user = auth()->user();

            try {
                Mail::to($user->email)->send(new ProSignUpMail($user));
                \Log::info("Mail sent to: " . $user->email);
            } catch (\Exception $e) {
                \Log::error("Failed to send mail to {$user->email}: " . $e->getMessage());
            }

            return response()->json([
                'status' => 200,
                'message' => "Company Information Created Successfully",
                'data' => [
                    'company' => $companyInformation,
                    'attributes' => $attributes,
                    'services' => $services,
                    'languages' => $languages,
                ],
            ]);
        } catch (Exception $e) {
            return $this->error("Something went wrong: " . $e->getMessage(), 500);
        }
    }


    public function update(Request $request)
    {
        try {
            $request->validate([
                'name' => 'nullable|string',
                'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
                'details' => 'nullable|string',
                'business_duration' => 'nullable|string',
                'team_members' => 'nullable|string',
                'competitive_advantages' => 'nullable|string',
                'customer_hiring_factors' => 'nullable|array',
                'customer_hiring_factors.*' => 'nullable|string',
                'service_type' => 'nullable|array',
                'service_type.*' => 'nullable|string',
                'insurance_number' => 'nullable|string',
                'license_number' => 'nullable|array',
                'license' => 'nullable|array',
                'license.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
                'work_area' => 'nullable|string',
                'service_radius' => 'nullable|string',
                'location' => 'nullable|string',
                'longitude' => 'nullable|string',
                'latitude' => 'nullable|string',
                'budget_preferences' => 'nullable|string',
                'referral_sources' => 'nullable|string',
                'language' => 'nullable|array',
                'language.*' => 'nullable|string',
                'warranty' => 'nullable|in:Yes,No',
                'payment_method' => 'nullable|array',

                'email' => 'nullable|string',
                'phone' => 'nullable|string',
                'adress' => 'nullable|string',
                'bio' => 'nullable|string',

                'faqs' => 'nullable|array',
                'faqs.*.question' => 'nullable|string',
                'faqs.*.answer' => 'nullable|string',

                'business_hours' => 'nullable|array',
                'business_hours.*.day' => 'nullable|string',
                'business_hours.*.from' => 'nullable|string',
                'business_hours.*.from_ampm' => 'nullable|in:AM,PM',
                'business_hours.*.to' => 'nullable|string',
                'business_hours.*.to_ampm' => 'nullable|in:AM,PM',
                'business_hours.*.is_open' => 'nullable|boolean',
            ]);

            // dd($request->all());

            $companyInformation = CompanyInformation::where('user_id', auth()->id())->firstOrFail();

            if ($request->hasFile('logo')) {
                $imagePath = Helper::fileUpload($request->file('logo'), 'company', time() . '_' . $request->file('logo')->getClientOriginalName());
                if ($imagePath !== null) {
                    Helper::fileDelete($companyInformation->logo);
                    $companyInformation->logo = $imagePath;
                }
            }

            $companyInformation->update([
                'name' => $request->name ?? $companyInformation->name,
                'details' => $request->details ?? $companyInformation->details,
                'business_duration' => $request->business_duration ?? $companyInformation->business_duration,
                'team_members' => $request->team_members ?? $companyInformation->team_members,
                'competitive_advantages' => $request->competitive_advantages ?? $companyInformation->competitive_advantages,
                'insurance_number' => $request->insurance_number ?? $companyInformation->insurance_number,
                'license_number' => $request->license_number ?? $companyInformation->license_number,
                'work_area' => $request->work_area ?? $companyInformation->work_area,
                'service_radius' => $request->service_radius ?? $companyInformation->service_radius,
                'location' => $request->location ?? $companyInformation->location,
                'longitude' => $request->longitude ?? $companyInformation->longitude,
                'latitude' => $request->latitude ?? $companyInformation->latitude,
                'budget_preferences' => $request->budget_preferences ?? $companyInformation->budget_preferences,
                'referral_sources' => $request->referral_sources ?? $companyInformation->referral_sources,
                'warranty' => $request->warranty ?? $companyInformation->warranty,
                'payment_method' => $request->payment_method  ?? $companyInformation->payment_method,


                // New fields:
                'email' => $request->email ?? $companyInformation->email,
                'phone' => $request->phone ?? $companyInformation->phone,
                'adress' => $request->adress ?? $companyInformation->adress,
                'bio' => $request->bio ?? $companyInformation->bio,
            ]);

            $attributes = $services = $languages = $licenses = $faqs = $businessHours = [];

            // Update Attributes
            if ($request->filled('customer_hiring_factors')) {
                Attribute::where('company_information_id', $companyInformation->id)->delete();
                foreach ($request->customer_hiring_factors as $factor) {
                    $attributes[] = Attribute::create([
                        'company_information_id' => $companyInformation->id,
                        'name' => $factor,
                        'status' => 'Active',
                    ]);
                }
            }

            // Update Services
            if ($request->filled('service_type')) {
                Service::where('company_information_id', $companyInformation->id)->delete();
                foreach ($request->service_type as $service) {
                    $services[] = Service::create([
                        'company_information_id' => $companyInformation->id,
                        'name' => $service,
                        'status' => 'Active',
                    ]);
                }
            }

            // Update Languages
            if ($request->filled('language')) {
                Language::where('company_information_id', $companyInformation->id)->delete();
                foreach ($request->language as $language) {
                    $languages[] = Language::create([
                        'company_information_id' => $companyInformation->id,
                        'name' => $language,
                        'status' => 'Active',
                    ]);
                }
            }

            // Update Licenses
            if ($request->has('license')) {
                $oldLicenses = License::where('company_information_id', $companyInformation->id)->get();
                foreach ($oldLicenses as $oldLicense) {
                    Helper::fileDelete($oldLicense->photo);
                }
                License::where('company_information_id', $companyInformation->id)->delete();

                foreach ($request->license as $licenseFile) {
                    $imagePath = Helper::fileUpload(
                        $licenseFile,
                        'company',
                        time() . '_' . $licenseFile->getClientOriginalName()
                    );
                    $licenses[] = License::create([
                        'company_information_id' => $companyInformation->id,
                        'photo' => $imagePath,
                        'status' => 'Active',
                    ]);
                }
            }

            // Update FAQs
            if ($request->filled('faqs')) {
                CompanyFaq::where('company_information_id', $companyInformation->id)->delete();

                foreach ($request->faqs as $faq) {
                    $faqs[] = CompanyFaq::create([
                        'company_information_id' => $companyInformation->id,
                        'question' => $faq['question'] ?? 'N/A',
                        'answer' => $faq['answer'] ?? 'N/A',
                    ]);
                }
            }


            // Update Business Hours
            if ($request->filled('business_hours')) {
                BusinessHour::where('company_information_id', $companyInformation->id)->delete();

                foreach ($request->business_hours as $hour) {
                    BusinessHour::create([
                        'company_information_id' => $companyInformation->id,
                        'day' => $hour['day'] ?? null,
                        'from' => $hour['from'] ?? null,
                        'from_ampm' => $hour['from_ampm'] ?? null,
                        'to' => $hour['to'] ?? null,
                        'to_ampm' => $hour['to_ampm'] ?? null,
                        'is_open' => isset($hour['is_open']) ? (bool)$hour['is_open'] : true,
                    ]);
                }
            }

            return $this->success(
                'Company Information Updated Successfully',
                [
                    'company' => $companyInformation,
                    'attributes' => $attributes,
                    'services' => $services,
                    'languages' => $languages,
                    'licenses' => $licenses,
                    'faqs' => $faqs,
                    'business_hours' => $companyInformation->businessHours, // Fetching updated business hours
                ]
            );
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    
}

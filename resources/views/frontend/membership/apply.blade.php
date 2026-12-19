@extends('frontend.layouts.app')

@section('title', 'Apply for Membership - IESL WA')

@section('content')
<!-- Hero Section -->
<section class="relative py-16 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">Get Started</span>
            <h1 class="text-4xl md:text-5xl font-display font-bold mt-2 mb-4">Membership Application</h1>
            <p class="text-xl text-white/80 max-w-2xl mx-auto">Complete the form below to apply for IESL WA membership</p>
        </div>
    </div>
</section>

<!-- Application Form - Multi-Step Wizard -->
<section class="section bg-gradient-to-br from-gray-50 to-white" x-data="membershipFormWizard()">
    <div class="container-custom">
        <div class="max-w-3xl mx-auto">
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-8 flex items-start animate-fade-in">
                <i class="fas fa-check-circle text-green-500 text-xl mr-4 mt-0.5" aria-hidden="true"></i>
                <div>
                    <h3 class="font-semibold text-green-800 mb-1">Application Submitted!</h3>
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            <!-- Progress Indicator -->
            <div class="mb-8 px-4 animate-on-scroll">
                <div class="flex items-center justify-between mb-2">
                    <template x-for="(step, index) in steps" :key="index">
                        <div class="flex items-center">
                            <div class="flex flex-col items-center relative">
                                <button @click="goToStep(index)"
                                        :disabled="!canGoToStep(index)"
                                        :class="getStepButtonClass(index)"
                                        class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold text-sm transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2"
                                        :aria-label="'Step ' + (index + 1) + ': ' + step.title + (currentStep === index ? ' (current)' : (index < currentStep ? ' (completed)' : ''))"
                                        :aria-current="currentStep === index ? 'step' : 'false'">
                                    <template x-if="index < currentStep && stepComplete[index]">
                                        <i class="fas fa-check text-xs" aria-hidden="true"></i>
                                    </template>
                                    <template x-if="index >= currentStep || !stepComplete[index]">
                                        <span x-text="index + 1"></span>
                                    </template>
                                </button>
                                <span class="text-xs mt-2 font-medium transition-colors duration-300 whitespace-nowrap"
                                      :class="getStepLabelClass(index)"
                                      x-text="step.title"></span>
                            </div>
                            <template x-if="index < steps.length - 1">
                                <div class="flex-1 h-0.5 min-w-[20px] mx-2 sm:mx-4 transition-colors duration-500"
                                     :class="index < currentStep && stepComplete[index] ? 'bg-emerald-500' : 'bg-gray-200'"></div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Form Container -->
            <div class="card-luxury p-8 md:p-12 relative overflow-hidden animate-on-scroll">
                <!-- Step progress bar inside card -->
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-brand-500 to-accent-500 transition-all duration-500 ease-out rounded-full"
                         :style="'width: ' + ((currentStep + 1) / steps.length * 100) + '%'"></div>
                </div>

                <form action="{{ route('membership.store') }}" method="POST" enctype="multipart/form-data" @submit.prevent="handleSubmit">
                    @csrf
                    <x-spam-protection />

                    <!-- Step 1: Personal Information -->
                    <div x-show="currentStep === 0" x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 -translate-x-4"
                         class="min-h-[400px]">
                        <h3 class="font-display font-bold text-xl mb-6 pb-3 border-b border-gray-100">
                            <i class="fas fa-user text-brand-500 mr-2" aria-hidden="true"></i>
                            Personal Information
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name <span class="text-red-500" aria-hidden="true">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                       x-model="formData.name"
                                       x-ref="nameInput"
                                       @input="validateField('name')"
                                       :class="getFieldClass('name')"
                                       class="w-full px-4 py-3 rounded-lg border focus:ring-2 focus:ring-brand-500 focus:border-transparent transition"
                                       placeholder="Enter your full name"
                                       aria-required="true"
                                       :aria-invalid="errors.name ? 'true' : 'false'">
                                <template x-if="errors.name">
                                    <p class="form-error mt-1.5" role="alert" x-text="errors.name"></p>
                                </template>
                                <template x-if="!errors.name && formData.name && formData.name.length > 2">
                                    <p class="form-success mt-1.5">
                                        <i class="fas fa-check-circle mr-1" aria-hidden="true"></i> Looks good!
                                    </p>
                                </template>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address <span class="text-red-500" aria-hidden="true">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                       x-model="formData.email"
                                       @input="validateField('email')"
                                       :class="getFieldClass('email')"
                                       class="w-full px-4 py-3 rounded-lg border focus:ring-2 focus:ring-brand-500 focus:border-transparent transition"
                                       placeholder="your@email.com"
                                       aria-required="true"
                                       :aria-invalid="errors.email ? 'true' : 'false'">
                                <template x-if="errors.email">
                                    <p class="form-error mt-1.5" role="alert" x-text="errors.email"></p>
                                </template>
                                <template x-if="!errors.email && formData.email && isValidEmail(formData.email)">
                                    <p class="form-success mt-1.5">
                                        <i class="fas fa-check-circle mr-1" aria-hidden="true"></i> Valid email!
                                    </p>
                                </template>
                            </div>

                            <div class="form-group md:col-span-2">
                                <label for="phone" class="form-label">Phone Number <span class="text-red-500" aria-hidden="true">*</span></label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                       x-model="formData.phone"
                                       @input="validateField('phone')"
                                       :class="getFieldClass('phone')"
                                       class="w-full px-4 py-3 rounded-lg border focus:ring-2 focus:ring-brand-500 focus:border-transparent transition"
                                       placeholder="+61 xxx xxx xxx"
                                       aria-required="true"
                                       :aria-invalid="errors.phone ? 'true' : 'false'">
                                <template x-if="errors.phone">
                                    <p class="form-error mt-1.5" role="alert" x-text="errors.phone"></p>
                                </template>
                                <p class="form-hint">Include country code (e.g., +61 for Australia)</p>
                            </div>

                            <div class="form-group md:col-span-2">
                                <label for="membership_type" class="form-label">Membership Type <span class="text-red-500" aria-hidden="true">*</span></label>
                                <select id="membership_type" name="membership_type" required
                                        x-model="formData.membership_type"
                                        @change="validateField('membership_type')"
                                        :class="getFieldClass('membership_type')"
                                        class="w-full px-4 py-3 rounded-lg border focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-white"
                                        aria-required="true"
                                        :aria-invalid="errors.membership_type ? 'true' : 'false'">
                                    <option value="" disabled selected>Select the membership category you are applying for</option>
                                    @foreach($membershipTypes as $type)
                                        <option value="{{ $type->name }}" @selected(old('membership_type') === $type->name)>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <template x-if="errors.membership_type">
                                    <p class="form-error mt-1.5" role="alert" x-text="errors.membership_type"></p>
                                </template>
                                <template x-if="!errors.membership_type && formData.membership_type">
                                    <p class="form-success mt-1.5">
                                        <i class="fas fa-check-circle mr-1" aria-hidden="true"></i> Selected.
                                    </p>
                                </template>
                                <p class="form-hint">
                                    <i class="fas fa-info-circle mr-1" aria-hidden="true"></i>
                                    Not sure? See our <a href="{{ route('membership.requirements') }}" class="text-brand-600 hover:underline">entry requirements</a>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Professional Information -->
                    <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 -translate-x-4"
                         class="min-h-[400px]">
                        <h3 class="font-display font-bold text-xl mb-6 pb-3 border-b border-gray-100">
                            <i class="fas fa-briefcase text-brand-500 mr-2" aria-hidden="true"></i>
                            Professional Information
                        </h3>

                        <div class="space-y-6">
                            <div class="form-group">
                                <label for="qualifications" class="form-label">Engineering Qualifications <span class="text-red-500" aria-hidden="true">*</span></label>
                                <div x-data="{ count: {{ strlen(old('qualifications')) }} }">
                                    <textarea id="qualifications" name="qualifications" rows="4" required maxlength="1000"
                                              x-model="formData.qualifications"
                                              @input="count = $event.target.value.length; validateField('qualifications')"
                                              :class="getFieldClass('qualifications')"
                                              class="w-full px-4 py-3 rounded-lg border focus:ring-2 focus:ring-brand-500 focus:border-transparent transition resize-none"
                                              placeholder="List your engineering degrees, certifications, and professional registrations..."
                                              aria-required="true"></textarea>
                                    <div class="flex justify-between mt-1.5">
                                        <template x-if="errors.qualifications">
                                            <p class="form-error" role="alert" x-text="errors.qualifications"></p>
                                        </template>
                                        <span class="text-xs transition-colors"
                                              :class="count > 900 ? 'text-amber-500' : 'text-gray-400'"
                                              x-text="count + '/1000'"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="experience" class="form-label">Work Experience <span class="text-red-500" aria-hidden="true">*</span></label>
                                <div x-data="{ count: {{ strlen(old('experience')) }} }">
                                    <textarea id="experience" name="experience" rows="4" required maxlength="1000"
                                              x-model="formData.experience"
                                              @input="count = $event.target.value.length; validateField('experience')"
                                              :class="getFieldClass('experience')"
                                              class="w-full px-4 py-3 rounded-lg border focus:ring-2 focus:ring-brand-500 focus:border-transparent transition resize-none"
                                              placeholder="Briefly describe your engineering experience, current role, and areas of expertise..."
                                              aria-required="true"></textarea>
                                    <div class="flex justify-between mt-1.5">
                                        <template x-if="errors.experience">
                                            <p class="form-error" role="alert" x-text="errors.experience"></p>
                                        </template>
                                        <span class="text-xs transition-colors"
                                              :class="count > 900 ? 'text-amber-500' : 'text-gray-400'"
                                              x-text="count + '/1000'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Documents -->
                    <div x-show="currentStep === 2" x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 -translate-x-4"
                         class="min-h-[400px]">
                        <h3 class="font-display font-bold text-xl mb-6 pb-3 border-b border-gray-100">
                            <i class="fas fa-file-alt text-brand-500 mr-2" aria-hidden="true"></i>
                            Documents (Optional)
                        </h3>

                        <div class="space-y-6">
                            <div class="form-group">
                                <label for="cv-upload" class="form-label">
                                    Upload CV/Resume <span class="text-gray-400 text-xs">(optional but recommended)</span>
                                </label>
                                <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-brand-500 transition-all cursor-pointer group"
                                     @click="$refs.cvInput.click()"
                                     @dragover.prevent="isDragging = true"
                                     @dragleave.prevent="isDragging = false"
                                     @drop.prevent="handleFileDrop($event)"
                                     :class="isDragging ? 'border-brand-500 bg-brand-50' : ''">
                                    <input type="file" name="cv" accept=".pdf,.doc,.docx" class="hidden" id="cv-upload"
                                           x-ref="cvInput"
                                           @change="handleFileSelect($event)">

                                    <!-- Preview State -->
                                    <template x-if="uploadedFile">
                                        <div class="flex items-center justify-center gap-4">
                                            <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-file-pdf text-red-500 text-xl" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-left">
                                                <p class="font-medium text-gray-700 truncate max-w-xs" x-text="uploadedFile.name"></p>
                                                <p class="text-xs text-gray-400" x-text="formatFileSize(uploadedFile.size)"></p>
                                            </div>
                                            <button type="button" @click="clearFile()"
                                                    class="ml-2 text-red-500 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition"
                                                    aria-label="Remove uploaded file">
                                                <i class="fas fa-times" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </template>

                                    <!-- Upload Placeholder -->
                                    <template x-if="!uploadedFile">
                                        <div>
                                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-brand-100 transition">
                                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 group-hover:text-brand-500 transition" aria-hidden="true"></i>
                                            </div>
                                            <p class="text-gray-600 font-medium mb-2">Click to upload or drag and drop</p>
                                            <p class="text-xs text-gray-400">PDF, DOC, DOCX (Max 5MB)</p>
                                        </div>
                                    </template>
                                </div>
                                <p class="form-hint mt-2">
                                    <i class="fas fa-info-circle mr-1" aria-hidden="true"></i>
                                    A detailed CV helps us process your application faster.
                                </p>
                                @error('cv')
                                    <p class="form-error mt-1.5" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Review & Submit -->
                    <div x-show="currentStep === 3" x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 -translate-x-4"
                         class="min-h-[400px]">
                        <h3 class="font-display font-bold text-xl mb-6 pb-3 border-b border-gray-100">
                            <i class="fas fa-check-double text-brand-500 mr-2" aria-hidden="true"></i>
                            Review Your Application
                        </h3>

                        <!-- Summary Card -->
                        <div class="bg-gray-50 rounded-xl p-6 mb-6">
                            <h4 class="font-semibold text-gray-700 mb-4">Personal Information</h4>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">Name:</span>
                                    <span class="font-medium text-gray-800 ml-2" x-text="formData.name || '—'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Email:</span>
                                    <span class="font-medium text-gray-800 ml-2" x-text="formData.email || '—'"></span>
                                </div>
                                <div class="col-span-2">
                                    <span class="text-gray-500">Phone:</span>
                                    <span class="font-medium text-gray-800 ml-2" x-text="formData.phone || '—'"></span>
                                </div>
                                <div class="col-span-2">
                                    <span class="text-gray-500">Membership Type:</span>
                                    <span class="font-medium text-gray-800 ml-2" x-text="formData.membership_type || '—'"></span>
                                </div>
                            </div>

                            <h4 class="font-semibold text-gray-700 mb-4 mt-6 pt-4 border-t border-gray-200">Professional Information</h4>
                            <div class="text-sm space-y-2">
                                <div>
                                    <span class="text-gray-500">Qualifications:</span>
                                    <p class="text-gray-800 mt-1 line-clamp-2" x-text="formData.qualifications || '—'"></p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Experience:</span>
                                    <p class="text-gray-800 mt-1 line-clamp-2" x-text="formData.experience || '—'"></p>
                                </div>
                                <div x-show="uploadedFile">
                                    <span class="text-gray-500">CV/Resume:</span>
                                    <span class="text-gray-800 ml-2" x-text="uploadedFile?.name"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Agreements -->
                        <div class="space-y-4 mb-6">
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <input type="checkbox" name="agree_terms" required
                                       x-model="formData.agree_terms"
                                       class="w-5 h-5 mt-0.5 text-brand-600 border-gray-300 rounded focus:ring-brand-500 focus:ring-2 cursor-pointer">
                                <span class="text-gray-600 text-sm leading-relaxed group-hover:text-gray-700 transition">
                                    I agree to the <a href="{{ route('membership.ethics') }}" class="text-brand-600 hover:underline font-medium">Code of Ethics</a> and
                                    <a href="{{ route('page.show', 'terms-of-service') }}" class="text-brand-600 hover:underline font-medium">Terms & Conditions</a> of IESL WA membership.
                                </span>
                            </label>

                            <!-- Google reCAPTCHA (rendered next to the submit button) -->
                            <x-recaptcha form="membership_application" />
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex items-center justify-between gap-4 mt-8 pt-6 border-t border-gray-100">
                        <!-- Back Button -->
                        <button type="button"
                                @click="prevStep()"
                                x-show="currentStep > 0"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-x-2"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                class="btn btn-outline px-6 py-3 text-sm font-semibold"
                                :disabled="loading">
                            <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i>
                            Back
                        </button>

                        <!-- Next / Submit Button -->
                        <button type="button"
                                @click="nextStep()"
                                x-show="currentStep < steps.length - 1"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-x-2"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                class="btn btn-primary px-6 py-3 text-sm font-semibold flex-1 sm:flex-none justify-center"
                                :disabled="!isCurrentStepValid() || loading"
                                :class="!isCurrentStepValid() ? 'opacity-50 cursor-not-allowed' : ''">
                            <span x-text="loading ? 'Processing...' : 'Continue'"></span>
                            <template x-if="!loading">
                                <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i>
                            </template>
                            <template x-if="loading">
                                <i class="fas fa-spinner fa-spin ml-2" aria-hidden="true"></i>
                            </template>
                        </button>

                        <!-- Final Submit Button -->
                        <button type="submit"
                                x-show="currentStep === steps.length - 1"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-x-2"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                class="btn btn-primary px-8 py-3 text-sm font-semibold flex-1 sm:flex-none justify-center"
                                :disabled="!formData.agree_terms || loading"
                                :class="!formData.agree_terms ? 'opacity-50 cursor-not-allowed' : ''">
                            <template x-if="loading">
                                <span><i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Submitting...</span>
                            </template>
                            <template x-if="!loading">
                                <span><i class="fas fa-paper-plane mr-2" aria-hidden="true"></i>Submit Application</span>
                            </template>
                        </button>
                    </div>

                    <p class="text-center text-gray-500 text-sm mt-4">
                        <i class="fas fa-clock mr-1" aria-hidden="true"></i>
                        We'll review your application and get back to you within 3-5 business days.
                    </p>
                </form>
            </div>

            <!-- Help Box -->
            <div class="mt-8 bg-brand-50 rounded-xl p-6 flex items-start animate-on-scroll">
                <i class="fas fa-question-circle text-brand-500 text-xl mr-4 mt-0.5" aria-hidden="true"></i>
                <div>
                    <h3 class="font-semibold text-brand-800 mb-1">Need Help?</h3>
                    <p class="text-brand-700 text-sm">
                        If you have questions about the application process, please
                        <a href="{{ route('contact') }}" class="underline hover:no-underline">contact us</a> or email
                        <a href="mailto:membership@ieslwa.org" class="underline hover:no-underline">membership@ieslwa.org</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function membershipFormWizard() {
    return {
        steps: [
            { title: 'Personal' },
            { title: 'Professional' },
            { title: 'Documents' },
            { title: 'Review' }
        ],
        currentStep: 0,
        stepComplete: [false, false, false, false],
        loading: false,
        isDragging: false,
        uploadedFile: null,

        formData: {
            name: '{{ old('name') }}',
            email: '{{ old('email') }}',
            phone: '{{ old('phone') }}',
            membership_type: '{{ old('membership_type') }}',
            qualifications: '{{ old('qualifications') }}',
            experience: '{{ old('experience') }}',
            agree_terms: false
        },

        errors: {},

        init() {
            // Re-validate on load if there are old values
            this.validateCurrentStep();
        },

        canGoToStep(index) {
            if (index <= this.currentStep) return true;
            // Can only go forward if all previous steps are complete
            for (let i = 0; i < index; i++) {
                if (!this.stepComplete[i]) return false;
            }
            return true;
        },

        goToStep(index) {
            if (!this.canGoToStep(index)) return;
            this.currentStep = index;
        },

        prevStep() {
            if (this.currentStep > 0) {
                this.currentStep--;
            }
        },

        nextStep() {
            if (!this.isCurrentStepValid()) return;
            this.stepComplete[this.currentStep] = true;
            if (this.currentStep < this.steps.length - 1) {
                this.currentStep++;
            }
        },

        isCurrentStepValid() {
            this.validateCurrentStep();
            return Object.keys(this.errors).length === 0 || this.currentStep === 2; // Documents step optional
        },

        validateCurrentStep() {
            this.errors = {};
            switch (this.currentStep) {
                case 0:
                    this.validateField('name');
                    this.validateField('email');
                    this.validateField('phone');
                    this.validateField('membership_type');
                    break;
                case 1:
                    this.validateField('qualifications');
                    this.validateField('experience');
                    break;
                case 2:
                    // Documents optional - no validation
                    break;
                case 3:
                    // Review step - final validation on submit
                    break;
            }
        },

        validateField(field) {
            const value = this.formData[field];
            switch (field) {
                case 'name':
                    if (!value || value.trim().length < 2) {
                        this.errors.name = 'Please enter your full name (at least 2 characters)';
                    } else {
                        delete this.errors.name;
                    }
                    break;
                case 'email':
                    if (!value) {
                        this.errors.email = 'Please enter your email address';
                    } else if (!this.isValidEmail(value)) {
                        this.errors.email = 'Please enter a valid email address';
                    } else {
                        delete this.errors.email;
                    }
                    break;
                case 'phone':
                    const phone = (value || '').trim();
                    if (!phone) {
                        this.errors.phone = 'Please enter your phone number';
                    } else if (!/^\+?[\d\s\-\(\)]{6,}$/.test(phone) || phone.length < 7 || phone.length > 20) {
                        this.errors.phone = 'Phone may only contain digits, spaces, +, -, ( ) and be 7–20 characters';
                    } else {
                        delete this.errors.phone;
                    }
                    break;
                case 'membership_type':
                    if (!value) {
                        this.errors.membership_type = 'Please select a membership type';
                    } else {
                        delete this.errors.membership_type;
                    }
                    break;
                case 'qualifications':
                    if (!value || value.trim().length < 10) {
                        this.errors.qualifications = 'Please provide more detail about your qualifications';
                    } else {
                        delete this.errors.qualifications;
                    }
                    break;
                case 'experience':
                    if (!value || value.trim().length < 10) {
                        this.errors.experience = 'Please provide more detail about your experience';
                    } else {
                        delete this.errors.experience;
                    }
                    break;
            }
        },

        isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        },

        getFieldClass(field) {
            if (this.errors[field]) {
                return 'border-red-500 focus:ring-red-500';
            }
            if (this.formData[field] && !this.errors[field]) {
                return 'border-emerald-500 focus:ring-emerald-500';
            }
            return 'border-gray-200';
        },

        getStepButtonClass(index) {
            if (this.currentStep === index) {
                return 'bg-brand-600 text-white border-brand-600 shadow-lg shadow-brand-600/20';
            }
            if (index < this.currentStep && this.stepComplete[index]) {
                return 'bg-emerald-500 text-white border-emerald-500';
            }
            if (index > this.currentStep) {
                return 'bg-gray-100 text-gray-400 border-gray-200';
            }
            return 'bg-gray-100 text-gray-600 border-gray-200';
        },

        getStepLabelClass(index) {
            if (this.currentStep === index) {
                return 'text-brand-600';
            }
            if (index < this.currentStep && this.stepComplete[index]) {
                return 'text-emerald-600';
            }
            return 'text-gray-400';
        },

        handleFileSelect(event) {
            const file = event.target.files[0];
            this.processFile(file);
        },

        handleFileDrop(event) {
            this.isDragging = false;
            const file = event.dataTransfer.files[0];
            this.processFile(file);
        },

        processFile(file) {
            if (!file) return;

            const validTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            const maxSize = 5 * 1024 * 1024; // 5MB

            if (!validTypes.includes(file.type)) {
                alert('Please upload a PDF, DOC, or DOCX file.');
                return;
            }

            if (file.size > maxSize) {
                alert('File size should be less than 5MB.');
                return;
            }

            this.uploadedFile = file;
        },

        clearFile() {
            this.uploadedFile = null;
            if (this.$refs.cvInput) {
                this.$refs.cvInput.value = '';
            }
        },

        formatFileSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        },

        isStepComplete(index) {
            return this.stepComplete[index] === true;
        },

        handleSubmit(event) {
            // Final validation before submit
            if (!this.formData.agree_terms) {
                alert('Please agree to the terms and conditions to submit your application.');
                return;
            }

            this.loading = true;
            event.target.submit();
        }
    };
}
</script>
@endpush
@endsection
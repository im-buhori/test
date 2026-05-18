
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Digital Marketing Campaign Brief Form</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

  <div class="max-w-5xl mx-auto my-10 px-4">
    <div class="bg-white rounded-2xl shadow-xl p-6 md:p-10">

      <!-- Header -->
      <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-blue-700 mb-3">
          Digital Marketing Campaign Brief
        </h1>
        <p class="text-slate-500">
          Please fill in the campaign details so our team can prepare the ad caption and creative direction.
        </p>
      </div>

      <form 
        action="submit.php" 
        method="POST"
        class="space-y-10"
      >

         <div class="mb-5">
            <label class="block text-sm font-semibold mb-2">
              Your/Manager Phone Number *
            </label>
            <input
              type="tel"
              name="manager_phone"
              required
              placeholder="6012xxxxxxx"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            >
          </div>

        <!-- Section 1 -->
        <section>
          <h2 class="text-xl font-bold text-blue-700 border-b pb-3 mb-6">
            1. Company / Brand Information
          </h2>

       

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-semibold mb-2">
                Company / Brand Name *
              </label>
              <input 
                type="text" 
                name="company_name" 
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
            </div>

            <div>
              <label class="block text-sm font-semibold mb-2">
                Industry / Business Type *
              </label>
              <input 
                type="text" 
                name="industry" 
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
            </div>
          </div>

          <div class="mt-5">
            <label class="block text-sm font-semibold mb-2">
              Website / Landing Page URL
            </label>
            <input 
              type="url" 
              name="website_url" 
              placeholder="https://example.com"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            >
          </div>

          <div class="mt-5">
            <label class="block text-sm font-semibold mb-2">
              Social Media Page Links
            </label>
            <textarea 
              name="social_media_links" 
              rows="4"
              placeholder="Facebook, Instagram, TikTok, Xiaohongshu links"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            ></textarea>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
            <div>
              <label class="block text-sm font-semibold mb-2">
                Brand Tone
              </label>
              <select 
                name="brand_tone"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
                <option value="">Select Brand Tone</option>
                <option value="Professional">Professional</option>
                <option value="Friendly">Friendly</option>
                <option value="Luxury">Luxury</option>
                <option value="Fun">Fun</option>
                <option value="Educational">Educational</option>
                <option value="High-Tech">High-Tech</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold mb-2">
                Preferred Language
              </label>

              <div class="flex flex-wrap gap-3">
                <label class="flex items-center gap-2 bg-slate-100 border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="preferred_language[]" value="English" class="w-4 h-4">
                  English
                </label>

                <label class="flex items-center gap-2 bg-slate-100 border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="preferred_language[]" value="Chinese" class="w-4 h-4">
                  Chinese
                </label>

                <label class="flex items-center gap-2 bg-slate-100 border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="preferred_language[]" value="Malay" class="w-4 h-4">
                  Malay
                </label>
              </div>
            </div>
          </div>
        </section>

        <!-- Section 2 -->
        <section>
          <h2 class="text-xl font-bold text-blue-700 border-b pb-3 mb-6">
            2. Campaign Information
          </h2>

          <div>
            <label class="block text-sm font-semibold mb-2">
              Product / Service to Promote *
            </label>
            <textarea 
              name="product_service" 
              rows="4"
              required
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            ></textarea>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
            <div>
              <label class="block text-sm font-semibold mb-2">
                Campaign Objective *
              </label>
              <select 
                name="campaign_objective" 
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
                <option value="">Select Objective</option>
                <option value="Awareness">Awareness</option>
                <option value="Leads">Leads</option>
                <option value="Sales">Sales</option>
                <option value="Website Traffic">Website Traffic</option>
                <option value="Engagement">Engagement</option>
                <option value="Branding">Branding</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold mb-2">
                Campaign Duration
              </label>
              <select 
                name="campaign_duration"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
                <option value="">Select Campaign Duration</option>
                <option value="1 week">1 Week</option>
                <option value="2 weeks">2 Weeks</option>
                <option value="1 month">1 Month</option>
                <option value="2 months">2 Months</option>
                <option value="3 months">3 Months</option>
                <option value="6 months">6 Months</option>
                <option value="Ongoing campaign">Ongoing Campaign</option>
              </select>
            </div>
          </div>

          <!-- Target Audience -->
          <div class="mt-8 bg-slate-50 border border-slate-200 rounded-xl p-5">
            <h3 class="text-lg font-bold text-slate-800 mb-5">
              Target Audience
            </h3>

            <div>
              <label class="block text-sm font-semibold mb-2">
                Target Audience Location
              </label>
              <input 
                type="text" 
                name="target_location" 
                placeholder="Example: Klang Valley, Kuala Lumpur, Malaysia"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
              <div>
                <label class="block text-sm font-semibold mb-2">
                  Target Age Group
                </label>
                <select 
                  name="target_age_group"
                  class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
                >
                  <option value="">Select Age Group</option>
                  <option value="18-24">18 - 24</option>
                  <option value="25-34">25 - 34</option>
                  <option value="35-44">35 - 44</option>
                  <option value="45-54">45 - 54</option>
                  <option value="55 and above">55 and above</option>
                  <option value="All age groups">All Age Groups</option>
                </select>
              </div>

              <div>
                <label class="block text-sm font-semibold mb-2">
                  Target Gender
                </label>
                <select 
                  name="target_gender"
                  class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
                >
                  <option value="">Select Gender</option>
                  <option value="All">All</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
              </div>
            </div>

            <div class="mt-5">
              <label class="block text-sm font-semibold mb-3">
                Customer Type
              </label>

              <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Business Owners">
                  Business Owners
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Working Adults">
                  Working Adults
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Parents">
                  Parents
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Students">
                  Students
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Homeowners">
                  Homeowners
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Corporate Clients">
                  Corporate Clients
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Government Sector">
                  Government Sector
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_type[]" value="Tourists">
                  Tourists
                </label>
              </div>
            </div>

            <div class="mt-5">
              <label class="block text-sm font-semibold mb-3">
                Customer Interest / Behaviour
              </label>

              <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Health and Wellness">
                  Health & Wellness
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Beauty and Skincare">
                  Beauty & Skincare
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Property">
                  Property
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Education">
                  Education
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Food and Beverage">
                  Food & Beverage
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Technology">
                  Technology
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Business Services">
                  Business Services
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Shopping">
                  Shopping
                </label>

                <label class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-4 py-3 cursor-pointer">
                  <input type="checkbox" name="customer_interest[]" value="Automotive">
                  Automotive
                </label>
              </div>
            </div>

            <div class="mt-5">
              <label class="block text-sm font-semibold mb-2">
                Additional Target Audience Notes
              </label>
              <textarea 
                name="target_audience_notes" 
                rows="4"
                placeholder="Example: Prefer Chinese-speaking business owners around Klang Valley"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              ></textarea>
            </div>
          </div>

          <div class="mt-5">
            <label class="block text-sm font-semibold mb-2">
              Customer Pain Points
            </label>
            <textarea 
              name="customer_pain_points" 
              rows="4"
              placeholder="What problems does your customer face?"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            ></textarea>
          </div>

          <div class="mt-5">
            <label class="block text-sm font-semibold mb-2">
              Main Selling Points / USP
            </label>
            <textarea 
              name="usp" 
              rows="4"
              placeholder="Why should customers choose you?"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            ></textarea>
          </div>

          <div class="mt-5">
            <label class="block text-sm font-semibold mb-2">
              Promotion / Offer
            </label>
            <textarea 
              name="promotion_offer" 
              rows="3"
              placeholder="Example: Free consultation, 20% discount, limited-time offer"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            ></textarea>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
            <div>
              <label class="block text-sm font-semibold mb-2">
                Call-To-Action
              </label>
              <select 
                name="call_to_action"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
                <option value="">Select CTA</option>
                <option value="WhatsApp Us">WhatsApp Us</option>
                <option value="Book Now">Book Now</option>
                <option value="Sign Up Now">Sign Up Now</option>
                <option value="Learn More">Learn More</option>
                <option value="Buy Now">Buy Now</option>
                <option value="Get Free Consultation">Get Free Consultation</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold mb-2">
                Contact / WhatsApp Number
              </label>
              <input 
                type="text" 
                name="whatsapp_number" 
                placeholder="+6012xxxxxxx"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
            </div>
          </div>
        </section>

        <!-- Section 3 -->
        <section>
          <h2 class="text-xl font-bold text-blue-700 border-b pb-3 mb-6">
            3. Creative Direction
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-semibold mb-2">
                Visual Theme Preference
              </label>
              <select 
                name="design_preference"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
                <option value="">Let AI Suggest</option>
                <option value="Modern Corporate">Modern Corporate</option>
                <option value="Luxury Premium">Luxury Premium</option>
                <option value="Bold Promotional">Bold Promotional</option>
                <option value="Clean Minimalist">Clean Minimalist</option>
                <option value="High-Tech Neon">High-Tech Neon</option>
                <option value="Lifestyle Emotional">Lifestyle Emotional</option>
                <option value="Fun and Colorful">Fun and Colorful</option>
                <option value="Trust and Authority">Trust and Authority</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold mb-2">
                Brand Colors
              </label>
              <input 
                type="text" 
                name="brand_colors" 
                placeholder="Example: Blue, white, black"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
            </div>
          </div>

          <div class="mt-5">
            <label class="block text-sm font-semibold mb-2">
              Design Reference / Sample Link
            </label>
            <input 
              type="url" 
              name="design_reference" 
              placeholder="Paste Canva / website / reference link"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            >
          </div>

          <div class="mt-5">
            <label class="block text-sm font-semibold mb-2">
              Do’s and Don’ts
            </label>
            <textarea 
              name="dos_and_donts" 
              rows="4"
              placeholder="Example: Avoid too much text, must use logo, prefer clean design"
              class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
            ></textarea>
          </div>
        </section>

        <!-- Section 4 -->
        <section>
          <h2 class="text-xl font-bold text-blue-700 border-b pb-3 mb-6">
            4. File / Asset Reference
          </h2>

          <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
            <p class="text-sm text-slate-600 mb-5">
              For the first version, we suggest using file links instead of direct upload. 
              This makes the n8n workflow easier to connect.
            </p>

            <div>
              <label class="block text-sm font-semibold mb-2">
                Logo Link
              </label>
              <input 
                type="url" 
                name="logo_link" 
                placeholder="Paste Google Drive / Dropbox / Canva logo link"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              >
            </div>

            <div class="mt-5">
              <label class="block text-sm font-semibold mb-2">
                Product / Service Photo Links
              </label>
              <textarea 
                name="product_photo_links" 
                rows="4"
                placeholder="Paste image links here, one link per line"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none"
              ></textarea>
            </div>
          </div>
        </section>

        <!-- Submit -->
        <div>
          <button 
            type="submit"
            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-4 rounded-xl transition"
          >
            Submit Campaign Brief
          </button>

          <p class="text-center text-sm text-slate-500 mt-4">
            After submission, the information will be sent to our AI workflow for caption and creative brief generation.
          </p>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // includes date
require_once '../../includes/sys-admin/estate/showEstate.php'; // show estate details
$title = 'View Estate - SHC Office Automation System'; // title in <head></head> tag
?>


<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
    <?php include '../../layouts/admin/navbar.php'; // navbar content ?>
    <?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <!-- title -->
            <div class="flex justify-between items-center">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Estate - <?= $estateOwnerInfo['account_no'] ?>
                </h2>
               <div class="flex gap-2 item-center">
               <button onclick="showModal('.service-modal')"
                    class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Services
                </button>
               <a href="./estates.php"
                    class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Estates
                </a>
               <a href="./edit-estate.php?id=<?= $estateOwnerInfo['account_no'] ?>"
                    class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Edit
                </a>
               </div>
            </div>

            <div>
                <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                    <ul class="flex overflow-x-auto text-nowrap -mb-px text-sm font-medium text-center"
                        id="default-styled-tab" data-tabs-toggle="#default-styled-tab-content"
                        data-tabs-active-classes="text-blue-600 hover:text-blue-600 dark:text-blue-500 dark:hover:text-blue-500 border-blue-600 dark:border-blue-500"
                        data-tabs-inactive-classes="dark:border-transparent text-gray-500 hover:text-gray-600 dark:text-gray-400 border-gray-100 hover:border-gray-300 dark:border-gray-700 dark:hover:text-gray-300"
                        role="tablist">
                        <li class="me-2" role="presentation">
                            <button class="inline-block p-4 border-b-2 rounded-t-lg" id="personal-styled-tab"
                                data-tabs-target="#styled-personal" type="button" role="tab"
                                aria-controls="personal" aria-selected="false">
                                Owner Info
                            </button>
                        </li>
                        <li class="me-2" role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="location-styled-tab" data-tabs-target="#styled-location" type="button"
                                role="tab" aria-controls="location" aria-selected="false">
                                Location Info
                            </button>
                        </li>
                      
                        <li class="me-2" role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="doc-styled-tab" data-tabs-target="#styled-image" type="button"
                                role="tab" aria-controls="image" aria-selected="false">
                                Property Image
                            </button>
                        </li>
                      
                        <li class="me-2" role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="doc-styled-tab" data-tabs-target="#styled-doc" type="button"
                                role="tab" aria-controls="doc" aria-selected="false">
                                Document
                            </button>
                        </li>
                        <li class="me-2" role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="property-styled-tab" data-tabs-target="#styled-property" type="button"
                                role="tab" aria-controls="property" aria-selected="false">
                                Property Info
                            </button>
                        </li>
                    
                        <li role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="map-styled-tab" data-tabs-target="#styled-map" type="button" role="tab"
                                aria-controls="map" aria-selected="false">
                                Map
                            </button>
                        </li>
                        <li role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="billing-styled-tab" data-tabs-target="#styled-billing" type="button"
                                role="tab" aria-controls="billing" aria-selected="false">
                                Billing Info
                            </button>
                        </li>
                        <li role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="services-styled-tab" data-tabs-target="#styled-services" type="button"
                                role="tab" aria-controls="services" aria-selected="false">
                                Services Info
                            </button>
                        </li>
                    </ul>
                </div>
                <div id="default-styled-tab-content">
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-property" role="tabpanel" aria-labelledby="property-tab">
                       
                            <section class="grid md:grid-cols-2 lg:grid-cols-3  gap-5 pt-5">
                                <!--Account Number -->
                                <div>
                                    <label for="account-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                       Account Number
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['account_no'] ?></span>
                                </div>

                                
                                <!-- street number -->
                                <div class="mb-4">
                                    <label for="file-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Rate
                                    </label>
                                    <span class="text-sm text-gray-400">GHS <?= $estateOwnerInfo['property_class_rate'] ?></span>
                                </div>
                               
                                <!-- property status -->
                                <div class="mb-4">
                                    <label for="property-status"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Account Status
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['account_status'] ?></span>
                                </div>

                                <div class="mb-4">
                                    <label for="parcel-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plot
                                        Size
                                    </label>
                                    <span class="text-sm text-gray-500"><?= $estateOwnerInfo['plot_size'] ?></span>
                                </div>
                              
                                <!-- property type - from table / database -->
                                <div class="mb-4">
                                    <label for="property-type"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Intrest Type
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['property_type'] ?></span>
                                </div>
                                <!-- category type - from table / database -->
                                <div class="mb-4">
                                    <label for="property-class"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Property Class
                                    </label>
                                    <span class="text-sm text-gray-400">
                                        <?= $estateOwnerInfo['property_class'] ?>
                                    </span>
                                </div>
                                <div class="mb-4">
                                    <label for="property-use"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Property Use
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['property_use'] ?></span>
                                </div>
                              
                                <!-- contract type - from table / database -->
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Contract type
                                    </label>
                                    <span class="text-sm text-gray-400"><?=$estateOwnerInfo['contract'];?></span>
                                </div>
                               
                                 <!-- no of years - from table / database -->
                                 <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Number of years
                                    </label>
                                    <span class="text-sm text-gray-400"><?=$estateOwnerInfo['number_of_years'];?></span>
                                </div>
                                <!-- lease period - from table / database -->
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Lease period (Years)
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['lease_period'] ?></span>
                                </div>
                                 <!-- purchase date - from table / database -->
                                 <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Date of Purchase
                                    </label>
                                    <span class="text-sm text-gray-400"><?= humanDate($estateOwnerInfo['purchase_date']) ?></span>
                                </div>
                                 <!-- purchase date - from table / database -->
                                 <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Purchase price (GHS)
                                    </label>
                                    <span class="text-sm text-gray-400"><?= roundOff($estateOwnerInfo['purchase_price']) ?></span>
                                </div>
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Date of Commencement
                                    </label>
                                    <span class="text-sm text-gray-400"><?= is_null($estateOwnerInfo['commencement_date']) ? '' : humanDate($estateOwnerInfo['commencement_date']) ?></span>
                                </div>
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Date of final payment
                                    </label>
                                    <span class="text-sm text-gray-400"><?= is_null($estateOwnerInfo['final_payment_date']) ? '' : humanDate($estateOwnerInfo['final_payment_date']) ?></span>
                                </div>
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Date of Collection of Keys
                                    </label>
                                    <span class="text-sm text-gray-400"><?= is_null($estateOwnerInfo['keys_collect_date']) ? '' : humanDate($estateOwnerInfo['keys_collect_date']) ?></span>
                                </div>
                                <!-- lease renewal - from table / database -->
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Date of Lease Expiry
                                    </label>
                                    <span class="text-sm text-gray-400"><?= humanDate($estateOwnerInfo['lease_expiry_date']) ?></span>
                                </div>
                                <!-- lease renewal - from table / database -->
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Date of Lease Renewal
                                    </label>
                                    <span class="text-sm text-gray-400"><?= humanDate($estateOwnerInfo['lease_renewal_date']) ?></span>
                                </div>
                                <!-- file no - from table / database -->
                                <div class="mb-4">
                                    <label for="property-category"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        File Number
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['file_no'] ?></span>
                                </div>
                                  <!-- file type - from table / database -->
                                  <div class="mb-4">
                                    <label for="file-type"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        File Type
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['file_type'] ?></span>
                                </div>
                                  <!-- Buss cert no - from table / database -->
                                  <div class="mb-4">
                                    <label for="file-type"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Business Cert Number
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['buss_cert_no'] ?></span>
                                </div>
                                
                                  <div class="mb-4">
                                    <label for="file-type"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Unit Type/Property Category
                                    </label>
                                    <span class="text-sm text-gray-400"><?= $estateOwnerInfo['unit_type'] ?></span>
                                </div>
                                
                                <?php if($estateOwnerInfo['unit_type'] === 'Apartment'): ?>
                                    <div class="mb-4">
                                        <label for="file-type"
                                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Apartment Number
                                        </label>
                                        <span class="text-sm text-gray-400"><?= $estateOwnerInfo['apart_no'] ?></span>
                                    </div>
                                <?php elseif($estateOwnerInfo['unit_type'] === 'Compound'): ?>
                                    <div class="mb-4">
                                        <label for="file-type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Compound Number
                                        </label>
                                        <span class="text-sm text-gray-400"><?= $estateOwnerInfo['compound_no'] ?></span>
                                    </div>
                                    <div class="mb-4">
                                        <label for="file-type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Room Number
                                        </label>
                                        <span class="text-sm text-gray-400"><?= $estateOwnerInfo['room_no'] ?></span>
                                    </div>
                                <?php elseif($estateOwnerInfo['unit_type'] === 'Flat'): ?>
                                    <div class="mb-4">
                                        <label for="file-type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Unit/Flat Number
                                        </label>
                                        <span class="text-sm text-gray-400"><?= $estateOwnerInfo['unit_no'] ?></span>
                                    </div> 
                                <?php endif ?> 
                            </section>
                           
                           
                        </form>
                   
                        </form>
                    </div>
                    <div class="hidden p-8 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-personal" role="tabpanel" aria-labelledby="personal-tab">
                            <section class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                                <!-- lessee name -->
                                <div class="mb-4">
                                    <label for="lesseeName"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Owner</label>
                                    <span class="text-sm text-gray-500"><?= $estateOwnerInfo['first_name'] . ' ' . $estateOwnerInfo['other_names'] . ' ' . $estateOwnerInfo['last_name'] ?></span>
                                </div>
                                <!-- contact -->
                                <div class="mb-4">
                                    <label for="contact"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Contact
                                    </label>
                                    <span class="text-sm text-gray-500"><?= $estateOwnerInfo['phone'] ?></span>
                                </div>
                                <!-- email -->
                                <div class="mb-4">
                                    <label for="email-address"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your
                                        Email</label>
                                    <div class="relative">
                                       
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['email'] ?></span>
                                    </div>
                                </div>
                                <!-- ghana post -->
                                <div class="mb-4">
                                    <label for="ghanaPost"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ghana Post</label>
                                    <span class="text-sm text-gray-500"><?= $estateOwnerInfo['ghana_post'] ?></span>
                                </div>
                                <!-- countries -->
                                <div class="mb-4">
                                    <label for="countries"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Country</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['country'] ?></span>
                                </div>
                                <!-- residential address -->
                                <div class="mb-4">
                                    <label for="residential-address"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Residential
                                        Address</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['address'] ?></span>
                                </div>
                                 <!-- ID type -->
                                 <div class="mb-4">
                                    <label for="residential-address"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        ID type</label>
                                    <span class="text-sm text-gray-500"><?= $estateOwnerInfo['id_type'] ?></span>
                                </div>
                                <!-- ID card -->
                                <div class="mb-4">
                                    <label for="residential-address"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        ID Number</label>
                                    <span class="text-sm text-gray-500"><?= $estateOwnerInfo['id_number'] ?></span>
                                </div>
                            </section>
                    </div>
                    
                    <div class="hidden p-8 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-doc" role="tabpanel" aria-labelledby="doc-tab">
                            <section class="w-full">
                              <form action="../../includes/sys-admin/estate/uploadEstateDocument.php?id=<?= $estateOwnerInfo['est_id'] ?>" method="post" enctype="multipart/form-data">
                                    <div class="flex justify-between items-center">
                                    <div class="mb-4">
                                        <label for="document-upload"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Document File Upload
                                        </label>
                                        <input type="file" name="document_file_path" accept=".pdf,.docx,.doc"
                                            class="block w-60 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                            aria-describedby="user_avatar_help" id="document-upload" required/>
                                    </div>
                                    <div class="mb-4">
                                        
                                    <label for="document-upload"
                                        class="btn-submit text-white flex items-center justify-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 cursor-pointer me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20"><path fill="currentColor" d="M17 7v3h-5v5H9v-5H4V7h5V2h3v5z"/></svg>
                                    </label>
                                    </div>
                                    </div>

                                    <div class="flex justify-end mt-10">
                                
                                
                                    <button type="submit"
                                        class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                        Submit
                                    </button>
                                </div>
                        </form>
                            <div class="w-full mt-10 space-y-4"  x-data="{
                                    responseMessage: null,
                                    async setSession(id, name) {
                            
                                        document.querySelector('#user').innerHTML = name
                                        
                                    
                                        const data = {
                                            sessionKey: id 
                                        };

                                        try {
                                            const response = await fetch('../../includes/sys-admin/estate/setEstateToDelete.php', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type' : 'application/json'
                                                },
                                                body: JSON.stringify(data)
                                            });

                                            const result = await response.text();
                                            this.responseMessage = result;
                                        
                                        } catch(error) {
                                            this.responseMesssage = 'Error:' + error.message;
                                        }
                                    }
                            }">
                            <?php if(!empty($docs)): ?>
                                    
                                <?php foreach($docs as $doc): ?>
                                        <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-gray-300 border-dashed">
                                        <div class="flex items-center justify-between">
                                        <?= $doc['file_name'] ?>
                                        <div class="flex gap-2">
                                        <a target="_blank" href="./view-file.php?id=<?= $doc['id'] ?>"
                                        class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                        View
                                        </a>
                                            <button  @click="setSession(<?= $doc['id'] ?>, '<?= $doc['file_name'] ?>')"  data-modal-target="delete-estate-modal" data-modal-toggle="delete-estate-modal"
                                            class="btn-submit text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                            Delete
                                            </button>
                                            </div>
                                            </div>
                                        </div>
                                    <?php endforeach ?>
                                      
                            <?php else: ?>
                               No document available.
                            <?php endif?>
                            </div>
                            </section>
                    </div>
  
                    
                    <div class="hidden p-8 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-image" role="tabpanel" aria-labelledby="image-tab">
                     
                            <section class="w-full">
                             <?php if(!empty($photos)): ?>
                                     <?php foreach($photos as $photo) ?>
                                     <img class="image-to-view h-96 w-96 mx-auto" 
                                     src="../../media/property-imgs/<?= $photo['file_name'] ?>" alt="Property" />
                                    <?php ?>
                                <?php else: ?>
                                No image available.
                             <?php endif?>
                            </section>
                    </div>
  
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-location" role="tabpanel" aria-labelledby="location-tab">        
                            <section class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 pt-5">
          
                                <!-- street number -->
                                <div class="mb-4">
                                    <label for="street-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Estate Name
                                    </label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['estate_name'] ?></span>
                                </div>
                              
                                
                                <!-- street name -->
                                <div class="mb-4">
                                    <label for="street-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Street
                                        Name</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['street_name'] ?></span>
                                </div>
                                <!-- street number -->
                                <div class="mb-4">
                                    <label for="street-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Street
                                        Number</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['street_number'] ?></span>
                                </div>
                                <!-- regions -->
                                <div class="mb-4">
                                    <label for="regions"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Region</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['region'] ?></span>
                                </div>

                                <!-- house number -->
                                <div class="mb-4">
                                    <label for="house-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">House
                                        Number</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['house_no'] ?></span>
                                </div>
                                <!-- ghana post -->
                                <div class="mb-4">
                                    <label for="ghana-post"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ghana Post
                                        (GPS)</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['estate_gh_post'] ?></span>
                                </div>
                                <div class="mb-4">
                                    <label for="property-address"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Property
                                        Address</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['estate_address'] ?></span>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="plot-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plot
                                        Number</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['plot_no'] ?></span>
                                </div>
                                <!-- block number -->
                                <div class="mb-4">
                                    <label for="block-number"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Block
                                        Number</label>
                                        <span class="text-sm text-gray-500"><?= $estateOwnerInfo['block_no'] ?></span>
                                </div>
                                <!-- Plot Number -->
                                <!-- Property Address -->
                               
                                <!-- Parcel Number -->
                                
                            </section>
                    </div>

                  
                    <!-- map content -->
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-map" role="tabpanel" aria-labelledby="map-tab">
                        <p>Map content goes here</p>
                    </div>
                    <!-- billing content -->
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dotted"
                        id="styled-billing" role="tabpanel" aria-labelledby="billing-tab" x-data="{
                                    init() {
                                            const self = this;
                                            const billSelect = new Choices('#bill-select', {
                                            removeItemButton: true,
                                            searchResultLimit: 10,
                                            renderChoiceLimit: 10,
                                            duplicateItemsAllowed: false,
                                            noResultsText: 'No results found',
                                            noChoicesText: 'No choices to choose from',
                                            itemSelectText: 'Select',
                                            searchPlaceholderValue: 'Search for bill type',
                                            placeholder: true,
                                            placeholderValue: 'Select', 
                                            shouldSort: false,
                                            searchFloor: 1,
                                            allowHTML: true
                                            });

                                              // Load  bill types when the page load
                                            fetch('../../includes/sys-admin/billings/bill-types/api/getNonRecurringBillTypesApi.php')
                                                .then(response => response.json())
                                                .then(data => {
                                        
                                                    this.billTypes = data

                                                    data.forEach(bill => {
                                                        billSelect.setChoices([{ value: bill.name, label: bill.name }], 'value', 'label', false);
                                                    });
                                                })
                                                .catch(error => {
                                                    console.log(error)
                                                });

                                            // Add event listener to get the selected bill type 
                                            billSelect.passedElement.element.addEventListener('change', function(event) {
                                                    
                                                    const name = billSelect.getValue(true)
                                                    console.log(name)
                                                    self.billTypeSelected(name) 

                                            }); 

                                        this.debounce(this.fetchData, 800);
                                    },
                                    data: [],
                                    loading: false,
                                    search: '',
                                    status: 'active',
                                    year:'',
                                    bill_type: '',
                                    pagination: {
                                        total: 0,
                                        per_page: 10,
                                        current_page: 1,
                                        total_pages: 0,
                                        links: []
                                    },
                                    billYearSelected(e){
                                       this.year = e.target.value
                                       this.fetchData()
                                    },
                                    billTypeSelected(name){
                                       this.bill_type = name
                                       this.fetchData()
                                    },
                                    fetchData() {
                                        
                                        this.loading = true;
                                        
                                    fetch(`../../includes/sys-admin/estate/billings/getEstateBillings.php?id=<?= $estate['id'] ?>&page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}&year=${this.year}&bill_type=${this.bill_type}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                
                                                this.data = data.data.data;
                                                this.pagination = data.data.pagination;
                                              
                                            })
                                            .catch((error) => {
                                               console.log(error)
                                                
                                            })
                                            .finally(() => this.loading = false );
                                    },
                                   
                                debounce(func, delay) {
                                    let timer;
                                    return function (...args) {
                                        clearTimeout(timer);
                                        timer = setTimeout(() => {
                                            func.apply(this, args);
                                        }, delay);
                                    };
                                },
                                prevPage() {
                                    if (this.pagination.current_page > 1) {
                                        this.pagination.current_page--;
                                        this.fetchData();
                                    }
                                },
                                nextPage() {
                                    if (this.pagination.current_page < this.pagination.total_pages) {
                                        this.pagination.current_page++;
                                        this.fetchData();
                                    }
                                },
                                  goToPage(page) {
                                    this.pagination.current_page = page;
                                    this.fetchData();
                                }
                            }" x-init="fetchData" x-cloak>
                                        <!-- filters -->
                <div
                    class="md:flex md:space-x-8 items-center space-y-4 md:space-y-0 pb-5 border-2 p-5 rounded-lg border-dashed border-gray-200 my-10">
                    <!-- filter by year -->
                    <div class="md:w-1/2">
                        
                            <select id="bill-select"  name="Bill Type"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    name="Bill Type" required>
                                    <option value="">Select Bill Type</option>
                                </select>
                        
                    </div>
                    <!-- filter by product -->
                    <div class="md:w-1/2">
                        <select @change="billYearSelected"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required>
                            <!--replace with data from database -->
                            <option value="">Select Year</option>
                            <?php
                            $currentYear = date('Y');
                            $startYear = 2024;
                            $endYear = $currentYear + 10;
                            for ($year = $startYear; $year <= $endYear; $year++) {
                                echo "<option value='$year'>$year</option>";
                            }
                            ?>
                        </select>
                    </div>
                 
                </div>   
                <div class="my-4 md:flex items-center justify-end lg:my-0">
                    <!-- search input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="search" id="onetime-searchInput" autofocus x-model="search" @input="fetchData" autocomplete="off" 
                            class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search Owner/Lesee" required />
                    </div>
                </div>
                  <!-- end of filters -->
                  <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <?php include '../../layouts/components/bills-table.php' ?>
                </div>
                        <!-- start of pagination -->
                        <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                                <div class="pagination" id="pagination" x-show="pagination.total > pagination.per_page"
                                class="pagination flex justify-center items-center gap-4 mt-4">
                                <!-- Pagination goes here -->
                            
                                <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="prevPage" :class="{ 'disabled:opacity-50' : pagination.current_page == 1 }" :disabled="pagination.current_page === 1">Previous</button>
                                <template x-for="page in pagination.total_pages" :key="page">
                                    <button class="px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" :class="{ 'bg-gray-400': page === pagination.current_page }" @click="goToPage(page)" x-text="page"></button>
                                </template>
                                <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="nextPage" :disabled="pagination.current_page === pagination.total_pages" :class="{ 'disabled:opacity-50' : pagination.current_page == pagination.total_pages }">Next</button>
                            </div>
                        </div>
                    </div>
                    <!-- services content -->
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-services" role="tabpanel" aria-labelledby="services-tab">
                        <p>Services content goes here</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


     <!-- Modal Structure For Service -->
     <div class="service-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                onclick="event.stopPropagation()">
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                        <div class="bg-white rounded-lg shadow-2xl p-6">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-3">
                                <h2
                                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                    Service
                                </h2>
                                <button onclick="hideModal(this.closest('.service-modal'))"
                                    class="text-gray-600 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                                    </svg>
                                </button>
                            </div>
                            <!-- Modal content -->
                            <form method="post" action="">
                                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="year"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Year</label>
                                        <select id="year" name="year"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                            <option>Select Year</option>
                                            <!-- Add other year options here -->
                                        </select>
                                    </div>
                                    <div>
                                        <label for="billType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill
                                            Type</label>
                                        <select id="billType" name="billType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Lease renewal</option>
                                            <option>Ground rent rate</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="generationType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Generation
                                            Type:</label>
                                        <select id="generationType" name="generationType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Generate Invoice</option>
                                            <option>Update All Existing Invoice</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="amountType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Amount
                                            Type:</label>
                                        <select id="amountType" name="amountType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Fee Fixing</option>
                                            <option>Fixed Amount</option>
                                        </select>
                                    </div>
                                </section>
                                <div class="flex justify-end pt-2 mt-4">
                                    <button type="submit"
                                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                        Upload
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


            <!-- Delete modal -->
    <div id="delete-estate-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg  text-gray-700 dark:text-white">
                        Delete Estate?
                    </h3>
                    
                    <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="delete-estate-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5" x-data>
                    <form class="space-y-4" method="post" action="../../includes/sys-admin/estate/deleteEstateDocument.php">
                    <p class="text-base text-gray-600">Delete  <span class="font-semibold" id="user"></span>? This action can't reversed.</p>

                        <div class="flex items-center gap-2 w-full">
                        <button type="button" data-modal-hide="delete-estate-modal" 
                            class=" text-white  w-1/2 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >Cancel</button>
                            <button type="submit" 
                                class=" text-white w-1/2 bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                               >Yes, delete</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include('../../layouts/admin/scripts.php') ?>
    <script src="./../../resources/js/choices.min.js"></script>
  
</body>

</html>
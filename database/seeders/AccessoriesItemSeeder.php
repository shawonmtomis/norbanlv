<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Accessories\AccessoriesItem;

class AccessoriesItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Delete existing records to avoid duplication on re-run
        AccessoriesItem::truncate(); 

        // Garment Accessories Data based on the provided list, sorted A-Z by Name
        $accessories = [
            // A
            ['name' => 'Anti Theft Tag (Hard Tag)', 'description' => 'A security device attached to the garment to prevent shoplifting.'],
            
            // B
            ['name' => 'Barcode Hangtag', 'description' => 'A hangtag specifically featuring a scannable product barcode for inventory.'],
            ['name' => 'Blister Poly', 'description' => 'A stiff, clear plastic packaging often used for small items or specific folding.'],

            // C
            ['name' => 'Care Label', 'description' => 'A label detailing washing, drying, and ironing instructions for the garment.'],
            ['name' => 'Carton', 'description' => 'The cardboard box used for bulk shipping and transportation.'],
            ['name' => 'Carton Sticker', 'description' => 'A sticker used to label the contents, destination, and quantity on the shipping carton.'],

            // D
            ['name' => 'Dacks Addi. Hangtag', 'description' => 'An additional or specialized hangtag for promotional or feature details.'],
            ['name' => 'Drawcord', 'description' => 'A simple cord or string used to pull through channels in hoods or waistbands.'],

            // E
            ['name' => 'Elastic (General)', 'description' => 'Stretchy material used for general elastication in cuffs or hems.'],
            ['name' => 'Elastics (Variety)', 'description' => 'A general term covering various types and widths of elastic tapes.'],
            ['name' => 'Eyelet', 'description' => 'A small metal or plastic ring used to reinforce holes for drawcords or ventilation.'],

            // F
            ['name' => 'Flat Drawstring', 'description' => 'A flat woven tape used as a drawstring.'],
            
            // G
            ['name' => 'Gum Tape', 'description' => 'Adhesive tape used to seal shipping cartons.'],

            // H
            ['name' => 'Hangtag', 'description' => 'A heavy-duty tag attached externally containing price and product information.'],
            ['name' => 'Hangtag Sticker', 'description' => 'An adhesive sticker applied to the hangtag for updates, pricing, or size variants.'],
            ['name' => 'Hangtag String', 'description' => 'The plastic or fabric loop used to attach the hangtag to the garment.'],
            
            // I
            ['name' => 'IC2 Hangtag', 'description' => 'A specialized or internal compliance-related hangtag.'],

            // J
            ['name' => 'Jacquard Elastic', 'description' => 'Woven elastic featuring a decorative pattern or brand logo.'],

            // L
            ['name' => 'Lot Satin Label', 'description' => 'A smooth satin label used for production lot tracking or specific compliance.'],

            // M
            ['name' => 'Main Label', 'description' => 'The primary label displaying the brand name or logo, usually located at the neck.'],
            ['name' => 'Metal Badge', 'description' => 'A decorative metallic component used for branding or embellishment.'],
            ['name' => 'Micro Pack', 'description' => 'A small packet, often containing silica gel, used to absorb moisture during shipping.'],
            
            // O
            ['name' => 'Oil Tissue', 'description' => 'Special tissue used to absorb oil or chemical residue during packing or shipment.'],
            
            // P
            ['name' => 'Plastic Film Hangtag', 'description' => 'A hangtag covered or made of thin plastic film for durability and finish.'],
            ['name' => 'Poly Bag', 'description' => 'The primary plastic bag used for individual packaging of the garment.'],
            ['name' => 'Poly Sticker', 'description' => 'A sticker used to seal or label the poly bag.'],

            // S
            ['name' => 'Sewing Thread', 'description' => 'The thread used for stitching and joining fabric components.'],
            ['name' => 'Size Label', 'description' => 'A small label indicating the garment size (e.g., S, M, L, 10).'],

            // T
            ['name' => 'Tubular Silicon Ending Drawcord', 'description' => 'A round cord with a plastic or silicone tip for easy threading and a finished look.'],

            // W
            ['name' => 'Woven Bottom Label', 'description' => 'A woven label typically sewn into the bottom hem or side seam for branding.'],
        ];

        foreach ($accessories as $item) {
            AccessoriesItem::create([
                'name' => $item['name'],
                'description' => $item['description'],
                'is_active' => true, // Default to active
            ]);
        }
    }
}
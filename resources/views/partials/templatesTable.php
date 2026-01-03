 <?php if (empty($data)) : ?>
     <tr>
         <td colspan="9" class="p-2 text-center bg-gray-100"> No data available in table.</td>
     </tr>
 <?php else : ?>
     <?php foreach ($data as $item) : ?>
         <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
             <td class="text-center p-3"><?= $item['id'] ?></td>
             <td class="text-center p-3"><?= ucfirst($item['name']) ?>
                 <?php if ($item['stock_bag'] === 'yes') : ?>
                     <sup class="bg-indigo-400 font-semibold px-0.5 rounded-md text-white text-xs">stock bag</sup>
                 <?php endif ?>
             </td>
             <td class="text-center p-3"><?= $item['is_public'] ?></td>
             <td class="text-center p-3"><?= $item['run_every'] ?></td>
             <td class="text-center p-3"><?= $item['run_frequency'] ?></td>
             <td class="text-center p-3"><?= $item['api_controlled'] ?></td>
             <td class="text-center p-3"><?= $item['status'] ?></td>
             <td class="text-center p-3"><?= $item['on_marketplace'] ?></td>
             <td class="text-center p-3"><?= $item['exchanges'] ?></td>
         </tr>
     <?php endforeach ?>
 <?php endif ?>
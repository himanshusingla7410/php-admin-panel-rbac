 <?php if (empty($data)) : ?>
     <tr>
         <td  colspan="11" class="py-2 text-center bg-gray-100"> No data available in table.</td>
     </tr>
 <?php else : ?>
     <?php foreach ($data as $item) : ?>
         <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
             <td class="text-center p-3"><?= $item['id'] ?></td>
             <td class="text-center p-3"><?= ucfirst($item['type']) ?></td>
             <td class="text-center p-3"><?= $item['name'] ?></td>
             <td class="text-center p-3"><?= $item['date'] ?></td>
             <td class="text-center p-3"><?= $item['end_date'] ?></td>
             <td class="text-center p-3"><?= $item['invoice'] ?></td>
             <td class="text-center p-3"><?= $item['status'] ?></td>
             <td class="text-center p-3"><?= $item['coupon'] ?></td>
         </tr>
     <?php endforeach ?>
 <?php endif ?>
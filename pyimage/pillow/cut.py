from PIL import Image
img = Image.open('shiva.jpg')
cropped = img.crop((150, 50, 500, 800))
cropped.save('cut_shiva.jpg')
img = Image.open('cut_shiva.jpg')
img.show()
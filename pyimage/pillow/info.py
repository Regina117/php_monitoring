from PIL import Image
img = Image.open('shiva.jpg')
print(img.format) # Просмотр формата изображения. Выведет 'JPEG'
print(img.mode) # Просмотр типа цветового пространства. Выведет 'RGB'
print(img.size) # Просмотр размера изображения. Выведет (568, 305)
print(img.filename) # Просмотр имени файла. Выведет 'test.jpg'
r, g, b = img.split()
histogram = img.histogram()
print(histogram) 
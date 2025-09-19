from gtts import gTTS
vocabList = open("vocab_a1.txt","r")
count = 0
language = 'en'
for line in vocabList:
	count += 1
	mytext = format(line.strip())
	spelling = ""
	for s in mytext:
		spelling = spelling + s + " "
	spelling = spelling + " . " + mytext + "."
	print(mytext)
	myobj = gTTS(text=spelling, lang=language, slow=True, tld='co.uk')
	myobj.save("speech/" + mytext + ".mp3")
vocabList.close()

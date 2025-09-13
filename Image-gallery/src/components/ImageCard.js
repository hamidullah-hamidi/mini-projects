function ImageCard({ image, id }) {
  const tags = image.tags.split(',');

  return (
    <div className='max-w-sm rounded overflow-hidden shadow-lg'>
      <img src={image.webformatURL} alt='' className='w-full' />
      <div className='px-6 py-4'>
        <div className=' font-bold text-purple-500 text-xl mb-2'>
          Photo by {image.user}
        </div>
        <ul>
          <li>
            <strong>views: </strong>
            {image.views}
          </li>
          <li>
            <strong>likes: </strong>
            {image.likes}
          </li>
          <li>
            <strong>downloads: </strong>
            {image.downloads}
          </li>
        </ul>
      </div>
      <div className='px-6 py-4'>
        {tags.map((tag) => (
          <span
            key={id}
            className=' inline-block bg-gray-200 rounded-2xl px-3 py-2 text-sm font-semibold text-gray-700 mr-2'
          >
            #{tag}
          </span>
        ))}
      </div>
    </div>
  );
}

export default ImageCard;
